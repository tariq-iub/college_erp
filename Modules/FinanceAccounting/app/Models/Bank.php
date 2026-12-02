<?php
namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bank extends Model
{
    use SoftDeletes;
    protected $fillable = ['bank_name', 'branch_code', 'address', 'account_title', 'account_number', 'is_collection_account', 'is_active'];
    protected function casts(): array { return ['is_collection_account' => 'boolean', 'is_active' => 'boolean']; }
}
