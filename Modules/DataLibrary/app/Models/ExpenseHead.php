<?php

namespace Modules\DataLibrary\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FinanceAccounting\Models\LedgerAccount;

class ExpenseHead extends Model
{
    use SoftDeletes;

    protected $fillable = ['code', 'name', 'category', 'description', 'ledger_account_id', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function ledgerAccount() { return $this->belongsTo(LedgerAccount::class); }

    public function save(array $options = []): bool
    {
        return DB::transaction(function () use ($options) {
            if ($this->isDirty('ledger_account_id') && $this->ledger_account_id !== null) {
                throw ValidationException::withMessages(['code' => 'Expense ledger accounts are assigned automatically.']);
            }
            $account = $this->ledger_account_id ? LedgerAccount::whereKey($this->ledger_account_id)->lockForUpdate()->firstOrFail() : null;
            if ($account && ($account->type !== 'expense' || $account->is_system || $account->student_registration_id !== null)) {
                throw ValidationException::withMessages(['code' => 'The linked ledger account cannot be used for an expense head.']);
            }
            $collision = LedgerAccount::where('code', $this->code)->lockForUpdate()->first();
            if ($collision && (! $account || $collision->id !== $account->id)) {
                throw ValidationException::withMessages(['code' => 'This code is already used by another ledger account.']);
            }
            if (! $account) {
                $account = new LedgerAccount(['type' => 'expense', 'is_system' => false]);
            }
            $account->fill(['code' => $this->code, 'name' => $this->name, 'is_active' => $this->is_active ?? true]);
            $account->save();
            $this->ledger_account_id = $account->id;
            return parent::save($options);
        });
    }

    public function delete(): ?bool
    {
        return DB::transaction(function () {
            $result = parent::delete();
            if ($result && $this->ledger_account_id) $this->ledgerAccount()->update(['is_active' => false]);
            return $result;
        });
    }
}
