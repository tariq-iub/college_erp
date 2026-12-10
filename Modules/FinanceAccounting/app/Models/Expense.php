<?php
namespace Modules\FinanceAccounting\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\DataLibrary\Models\ExpenseHead;
class Expense extends Model {
    use SoftDeletes;
    protected $fillable = ['expense_number','expense_date','due_date','expense_head_id','vendor_id','bill_reference','amount','paid_amount','status','narration','journal_entry_id','created_by'];
    protected function casts(): array { return ['expense_date'=>'date','due_date'=>'date','amount'=>'integer','paid_amount'=>'integer']; }
    public function head() { return $this->belongsTo(ExpenseHead::class, 'expense_head_id')->withTrashed(); }
    public function vendor() { return $this->belongsTo(Vendor::class)->withTrashed(); }
    public function journalEntry() { return $this->belongsTo(JournalEntry::class); }
    public function vouchers() { return $this->hasMany(PaymentVoucher::class); }
}
