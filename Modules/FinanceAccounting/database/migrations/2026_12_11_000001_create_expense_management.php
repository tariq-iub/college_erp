<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('vendors') && ! Schema::hasColumns('vendors', ['id','code','name','phone','email','address','ntn_cnic','ledger_account_id','is_active','deleted_at','created_at','updated_at'])) {
            throw new \RuntimeException('The existing vendors table does not match the expense-management schema.');
        }
        // SQLite rebuilds tables when changing a column; restore the immutable-entry triggers afterwards.
        $triggers = DB::getDriverName() === 'sqlite'
            ? DB::table('sqlite_master')->where('type', 'trigger')->whereIn('tbl_name', ['journal_entries', 'journal_lines'])->pluck('sql', 'name')->all()
            : [];
        if ($triggers) {
            foreach (array_keys($triggers) as $name) DB::unprepared('DROP TRIGGER IF EXISTS "'.str_replace('"', '""', $name).'"');
        }
        Schema::table('journal_entries', function (Blueprint $table) { $table->string('entry_type', 32)->change(); });
        foreach ($triggers as $name => $sql) {
            if (! DB::table('sqlite_master')->where('type', 'trigger')->where('name', $name)->exists()) DB::unprepared($sql);
        }
        if (! Schema::hasTable('vendors')) {
            Schema::create('vendors', function (Blueprint $table) {
                $table->id(); $table->string('code')->unique(); $table->string('name');
                $table->string('phone')->nullable(); $table->string('email')->nullable(); $table->text('address')->nullable(); $table->string('ntn_cnic')->nullable();
                $table->foreignId('ledger_account_id')->nullable()->unique()->constrained('ledger_accounts')->restrictOnDelete();
                $table->boolean('is_active')->default(true); $table->softDeletes(); $table->timestamps();
            });
        }
        Schema::create('expenses', function (Blueprint $table) {
            $table->id(); $table->string('expense_number')->unique(); $table->date('expense_date'); $table->date('due_date')->nullable();
            $table->foreignId('expense_head_id')->constrained('expense_heads')->restrictOnDelete(); $table->foreignId('vendor_id')->constrained('vendors')->restrictOnDelete();
            $table->string('bill_reference')->nullable(); $table->unsignedBigInteger('amount'); $table->unsignedBigInteger('paid_amount')->default(0);
            $table->string('status')->default('unpaid'); $table->text('narration');
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->softDeletes(); $table->timestamps();
        });
        Schema::create('payment_vouchers', function (Blueprint $table) {
            $table->id(); $table->string('voucher_number')->unique(); $table->foreignId('expense_id')->constrained('expenses')->restrictOnDelete();
            $table->foreignId('vendor_id')->constrained('vendors')->restrictOnDelete(); $table->date('payment_date'); $table->unsignedBigInteger('amount');
            $table->string('payment_method'); $table->foreignId('bank_id')->nullable()->constrained('banks')->restrictOnDelete();
            $table->string('reference_number')->nullable(); $table->text('narration')->nullable(); $table->string('status')->default('posted');
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps();
        });
    }
    public function down(): void
    {
        if (DB::table('expenses')->exists() || DB::table('payment_vouchers')->exists()) {
            throw new \RuntimeException('Cannot roll back expense management while expense or payment records exist.');
        }
        Schema::dropIfExists('payment_vouchers'); Schema::dropIfExists('expenses');
        // Vendors may predate this migration and journal types may be in use; retain both.
    }
};
