<?php
namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Vendor extends Model
{
    use SoftDeletes;
    protected $fillable = ['code', 'name', 'phone', 'email', 'address', 'ntn_cnic', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function ledgerAccount() { return $this->belongsTo(LedgerAccount::class); }
    public function expenses() { return $this->hasMany(Expense::class); }

    public function save(array $options = []): bool
    {
        return DB::transaction(function () use ($options) {
            if ($this->isDirty('ledger_account_id') && $this->ledger_account_id !== null) throw ValidationException::withMessages(['code' => 'Vendor accounts are assigned automatically.']);
            $account = $this->ledger_account_id ? LedgerAccount::whereKey($this->ledger_account_id)->lockForUpdate()->firstOrFail() : null;
            $accountCode = 'VENDOR-'.$this->code;
            $collision = LedgerAccount::where('code', $accountCode)->lockForUpdate()->first();
            if ($account && ($account->type !== 'liability' || $account->is_system || $account->student_registration_id !== null)) throw ValidationException::withMessages(['code' => 'The linked account is not a vendor liability account.']);
            if ($collision && (! $account || $collision->id !== $account->id)) throw ValidationException::withMessages(['code' => 'The vendor ledger account code is already in use.']);
            $account ??= new LedgerAccount(['type' => 'liability', 'is_system' => false]);
            $account->fill(['code' => $accountCode, 'name' => 'Vendor Payable - '.$this->name, 'is_active' => $this->is_active ?? true])->save();
            $this->ledger_account_id = $account->id;
            return parent::save($options);
        });
    }
    public function delete(): ?bool { return DB::transaction(function () { $result = parent::delete(); if ($result && $this->ledger_account_id) $this->ledgerAccount()->update(['is_active' => false]); return $result; }); }
}
