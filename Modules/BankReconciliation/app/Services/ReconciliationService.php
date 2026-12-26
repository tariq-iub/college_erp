<?php

namespace Modules\BankReconciliation\Services;

use App\Support\Csv;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\BankReconciliation\Models\BankStatement;
use Modules\BankReconciliation\Models\StatementLine;
use Modules\BankReconciliation\Models\StatementMatch;
use Modules\FinanceAccounting\Contracts\BankTransactions;
use Modules\IdentityAccess\Services\AuditService;

/**
 * Statements of a bank account, one after the other, matched to Finance's transactions.
 *
 * Every change locks the statement first. A closed statement cannot change until it is reopened.
 */
class ReconciliationService
{
    /** Without a matching reference, a transaction this many days from the line still matches when it is the only one. */
    private const MATCH_DAYS = 5;

    public function __construct(private BankTransactions $transactions, private AuditService $audit) {}

    /** @param  array{bank_id: int, starts_on: string, ends_on: string, opening_balance: float, closing_balance: float}  $data */
    public function create(array $data, int $userId): BankStatement
    {
        return DB::transaction(function () use ($data, $userId) {
            $previous = BankStatement::where('bank_id', $data['bank_id'])->orderByDesc('starts_on')->lockForUpdate()->first();
            if ($previous && ! $previous->closed_at) $this->fail('bank_id', 'Close the last statement of this bank first.');
            if ($previous && $data['starts_on'] <= $previous->ends_on->toDateString()) $this->fail('starts_on', 'The statement must start after the last one, which ended on '.format_date($previous->ends_on).'.');
            if ($previous && $this->cents($previous->closing_balance) !== $this->cents($data['opening_balance'])) $this->fail('opening_balance', 'The opening balance must equal the last closing balance of '.number_format($previous->closing_balance, 2).'.');

            return BankStatement::create($data + ['created_by' => $userId]);
        });
    }

    public function delete(int $statementId): void
    {
        DB::transaction(function () use ($statementId) {
            $statement = $this->open($statementId);
            if (StatementMatch::whereIn('line_id', $statement->lines()->select('id'))->exists()) $this->fail('statement', 'Remove the matches of this statement before deleting it.');
            $statement->delete();
        });
    }

    /** Add all lines of a CSV statement, or none of them. */
    public function import(int $statementId, UploadedFile $file): int
    {
        return DB::transaction(function () use ($statementId, $file) {
            $statement = $this->open($statementId);
            if ($statement->lines()->exists()) $this->fail('file', 'This statement already has lines. Remove them first, so that none is imported twice.');
            $lines = $this->read($statement, $file);
            $statement->lines()->createMany($lines);

            return count($lines);
        });
    }

    /** @param  array{date: string, description: string, reference: ?string, amount: float}  $data */
    public function addLine(int $statementId, array $data): void
    {
        DB::transaction(function () use ($statementId, $data) {
            $statement = $this->open($statementId);
            if ($data['date'] < $statement->starts_on->toDateString() || $data['date'] > $statement->ends_on->toDateString()) $this->fail('date', 'The date must be within the statement.');
            $statement->lines()->create($data);
        });
    }

    /** Remove one line, or every line without a match. */
    public function removeLines(int $statementId, ?int $lineId = null): int
    {
        return DB::transaction(function () use ($statementId, $lineId) {
            $lines = $this->open($statementId)->lines()->whereDoesntHave('matches')->when($lineId, fn ($query, $id) => $query->whereKey($id));
            if ($lineId && ! $lines->exists()) $this->fail('line', 'Remove the match of this line first.');

            return StatementLine::whereIn('id', $lines->pluck('id'))->delete();
        });
    }

    /** @param  array<int, string>  $keys */
    public function match(int $statementId, int $lineId, array $keys): void
    {
        DB::transaction(function () use ($statementId, $lineId, $keys) {
            $statement = $this->open($statementId);
            $line = $this->unmatched($statement, $lineId);
            $keys = array_values(array_unique($keys));
            $transactions = $this->transactions->forBank($statement->bank_id, $keys, true);
            if ($transactions->count() !== count($keys) || StatementMatch::whereIn('transaction_key', $keys)->exists()) $this->fail('keys', 'The transactions have changed. Reload the page and select them again.');
            if ($transactions->sum('amount') * 100 !== $this->cents($line->amount)) $this->fail('keys', 'The selected transactions add up to '.number_format($transactions->sum('amount'), 2).', but the line is '.number_format($line->amount, 2).'.');
            $this->saveMatch($line, $keys);
        });
    }

    /**
     * Match lines that fit exactly one transaction of the same amount: first by reference, then by date.
     *
     * @return int The number of lines matched.
     */
    public function autoMatch(int $statementId): int
    {
        return DB::transaction(function () use ($statementId) {
            $statement = $this->open($statementId);
            $lines = $statement->lines()->whereDoesntHave('matches')->whereNull('note')->get();
            $free = $this->available($statement);
            $clean = fn (?string $reference) => ltrim(preg_replace('/[^a-z0-9]/', '', mb_strtolower((string) $reference)), '0');
            $near = fn ($line, $transaction) => abs($line->date->diffInDays(Carbon::parse($transaction->date))) <= self::MATCH_DAYS;
            $rules = [
                fn ($line, $transaction) => $clean($line->reference) !== '' && $clean($line->reference) === $clean($transaction->reference),
                fn ($line, $transaction) => $near($line, $transaction) && ($clean($line->reference) === '' || $clean($transaction->reference) === ''),
            ];
            $count = 0;
            foreach ($rules as $fits) {
                $pairs = [];
                foreach ($lines as $line) foreach ($free as $transaction) if ($transaction->amount * 100 === $this->cents($line->amount) && $fits($line, $transaction)) $pairs[] = [$line->id, $transaction->key];
                // Two possible answers are left for a person to decide.
                $perLine = array_count_values(array_column($pairs, 0));
                $perKey = array_count_values(array_column($pairs, 1));
                foreach ($pairs as [$lineId, $key]) {
                    if ($perLine[$lineId] > 1 || $perKey[$key] > 1 || $this->transactions->forBank($statement->bank_id, [$key], true)->isEmpty()) continue;
                    $this->saveMatch($lines->find($lineId), [$key]);
                    $lines = $lines->except([$lineId]);
                    $free->forget($key);
                    $count++;
                }
            }

            return $count;
        });
    }

    /** Post a line that Finance does not have, as a bank charge or bank profit. */
    public function post(int $statementId, int $lineId, int $userId): void
    {
        DB::transaction(function () use ($statementId, $lineId, $userId) {
            $statement = $this->open($statementId);
            $line = $this->unmatched($statement, $lineId);
            if ($this->cents($line->amount) % 100 !== 0) $this->fail('line', 'The ledger holds whole amounts only. Add a note to this line instead.');
            $this->saveMatch($line, [$this->transactions->postAdjustment($statement->bank_id, $line->date->toDateString(), (int) round($line->amount), $line->description, $userId)], true);
        });
    }

    /** Remove a match. A bank charge or profit posted from the line is reversed. */
    public function unmatch(int $statementId, int $lineId, int $userId): void
    {
        DB::transaction(function () use ($statementId, $lineId, $userId) {
            $matches = $this->open($statementId)->lines()->findOrFail($lineId)->matches()->get();
            StatementMatch::whereIn('id', $matches->modelKeys())->delete();
            foreach ($matches->where('posted_here', true) as $match) $this->transactions->reverseAdjustment($match->transaction_key, $userId);
        });
    }

    /** Explain a line that will not be matched, or clear the explanation. */
    public function note(int $statementId, int $lineId, ?string $note): void
    {
        DB::transaction(fn () => $this->unmatched($this->open($statementId), $lineId)->update(['note' => $note]));
    }

    public function close(int $statementId, int $userId): void
    {
        DB::transaction(function () use ($statementId, $userId) {
            $statement = $this->open($statementId);
            if ($this->difference($statement) !== 0.0) $this->fail('statement', 'The opening balance and lines do not add up to the closing balance. The difference is '.number_format($this->difference($statement), 2).'.');
            $left = $statement->lines()->whereDoesntHave('matches')->whereNull('note')->count();
            if ($left > 0) $this->fail('statement', "Match or explain every line first. {$left} left.");
            $statement->update(['closed_at' => now(), 'closed_by' => $userId]);
            $this->audit->log('bank_statement.closed', 'Bank statement reconciled.', $statement, ['bank_id' => $statement->bank_id, 'ends_on' => $statement->ends_on->toDateString(), 'closing_balance' => $statement->closing_balance]);
        });
    }

    public function reopen(int $statementId, string $reason): void
    {
        DB::transaction(function () use ($statementId, $reason) {
            $statement = BankStatement::whereKey($statementId)->whereNotNull('closed_at')->lockForUpdate()->firstOrFail();
            if (BankStatement::where('bank_id', $statement->bank_id)->where('starts_on', '>', $statement->ends_on)->exists()) $this->fail('statement', 'Only the last statement of a bank can be reopened.');
            $statement->update(['closed_at' => null, 'closed_by' => null]);
            $this->audit->log('bank_statement.reopened', 'Bank statement reopened.', $statement, ['reason' => $reason]);
        });
    }

    /** Closing balance less the opening balance and lines. */
    public function difference(BankStatement $statement): float
    {
        $lines = $statement->lines()->pluck('amount')->sum(fn ($amount) => $this->cents((float) $amount));

        return ($this->cents($statement->closing_balance) - $this->cents($statement->opening_balance) - $lines) / 100;
    }

    /**
     * Finance's transactions that are not in this statement or an earlier one, up to its last day.
     * Older transactions than the bank's first statement count as settled before it.
     *
     * @return Collection<string, object>
     */
    public function outstanding(BankStatement $statement): Collection
    {
        $statements = BankStatement::where('bank_id', $statement->bank_id);
        $first = substr((clone $statements)->min('starts_on'), 0, 10);
        $settled = StatementMatch::whereIn('line_id', StatementLine::whereIn('statement_id', $statements->whereDate('starts_on', '<=', $statement->starts_on)->select('id'))->select('id'))->pluck('transaction_key')->flip();

        return $this->transactions->forBank($statement->bank_id)->filter(fn ($transaction) => $transaction->date >= $first && $transaction->date <= $statement->ends_on->toDateString() && ! isset($settled[$transaction->key]));
    }

    /**
     * Transactions that a line of this statement can be matched to.
     *
     * @return Collection<string, object>
     */
    public function available(BankStatement $statement): Collection
    {
        $transactions = $this->transactions->forBank($statement->bank_id);
        $used = StatementMatch::whereIn('transaction_key', $transactions->keys())->pluck('transaction_key')->flip();

        return $transactions->reject(fn ($transaction) => isset($used[$transaction->key]) || $transaction->date > $statement->ends_on->copy()->addDays(self::MATCH_DAYS)->toDateString());
    }

    private function saveMatch(StatementLine $line, array $keys, bool $postedHere = false): void
    {
        $line->matches()->createMany(array_map(fn ($key) => ['transaction_key' => $key, 'posted_here' => $postedHere], $keys));
        $line->update(['note' => null]);
    }

    private function open(int $statementId): BankStatement
    {
        $statement = BankStatement::whereKey($statementId)->lockForUpdate()->firstOrFail();
        if ($statement->closed_at) $this->fail('statement', 'This statement is closed. Reopen it to change it.');

        return $statement;
    }

    private function unmatched(BankStatement $statement, int $lineId): StatementLine
    {
        $line = $statement->lines()->findOrFail($lineId);
        if ($line->matches()->exists()) $this->fail('line', 'This line is already matched.');

        return $line;
    }

    /** @return array<int, array{date: string, description: string, reference: ?string, amount: float}> */
    private function read(BankStatement $statement, UploadedFile $file): array
    {
        $rows = Csv::read($file) ?? $this->fail('file', 'Save the statement as a CSV file in UTF-8 format, with up to 5,000 rows.');
        $header = array_map(fn ($cell) => mb_strtolower(trim((string) $cell)), array_shift($rows) ?? []);
        $at = array_flip($header);
        if (! isset($at['date'], $at['description']) || ! (isset($at['amount']) || isset($at['debit'], $at['credit']))) $this->fail('file', 'The first row must have the headings Date, Description, Reference, Debit, and Credit.');
        [$lines, $errors] = [[], []];
        foreach ($rows as $number => $row) {
            $cell = fn (string $name) => isset($at[$name]) ? trim((string) ($row[$at[$name]] ?? '')) : '';
            if (trim(implode('', $row)) === '') continue;
            $label = 'Row '.($number + 2).': ';
            $date = $this->date($cell('date'));
            $amount = isset($at['amount']) ? $this->money($cell('amount')) : (($debit = $this->money($cell('debit') ?: '0')) === null || ($credit = $this->money($cell('credit') ?: '0')) === null ? null : $credit - $debit);
            if (! $date) $errors[] = $label.'the date is not clear. Use the form 2026-12-31 or 31-12-2026.';
            elseif ($date < $statement->starts_on->toDateString() || $date > $statement->ends_on->toDateString()) $errors[] = $label.'the date is outside this statement.';
            elseif (! $amount) $errors[] = $label.'the amount is missing or is not a number.';
            else $lines[] = ['date' => $date, 'description' => mb_substr($cell('description') ?: 'Bank Transaction', 0, 255), 'reference' => mb_substr($cell('reference'), 0, 100) ?: null, 'amount' => round($amount, 2)];
        }
        if ($errors) throw ValidationException::withMessages(['file' => [...array_slice($errors, 0, 10), ...(count($errors) > 10 ? [(count($errors) - 10).' more rows have problems.'] : [])]]);
        if ($lines === []) $this->fail('file', 'The file has no transactions.');

        return $lines;
    }

    private function date(string $value): ?string
    {
        foreach (['Y-m-d', 'd-m-Y', 'd/m/Y'] as $format) {
            $date = \DateTimeImmutable::createFromFormat('!'.$format, $value);
            if ($date && $date->format($format) === $value) return $date->format('Y-m-d');
        }

        return null;
    }

    private function money(string $value): ?float
    {
        $value = str_replace([',', ' '], '', $value);

        return preg_match('/^-?\d{1,11}(\.\d{1,2})?$/', $value) ? (float) $value : null;
    }

    private function cents(float $amount): int
    {
        return (int) round($amount * 100);
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
