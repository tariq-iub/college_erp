<?php
namespace Modules\FinanceAccounting\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class PaymentVoucher extends Model {
    protected $fillable = ['voucher_number','expense_id','vendor_id','payment_date','amount','payment_method','bank_id','reference_number','narration','status','journal_entry_id','created_by'];
    protected function casts(): array { return ['payment_date'=>'date','amount'=>'integer']; }
    public function expense() { return $this->belongsTo(Expense::class)->withTrashed(); }
    public function vendor() { return $this->belongsTo(Vendor::class)->withTrashed(); }
    public function bank() { return $this->belongsTo(Bank::class)->withTrashed(); }
    public function journalEntry() { return $this->belongsTo(JournalEntry::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
