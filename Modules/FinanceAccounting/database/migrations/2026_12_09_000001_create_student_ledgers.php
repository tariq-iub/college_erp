<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration {
    public function up(): void {
        Schema::create('ledger_accounts', function (Blueprint $table) {
            $table->id(); $table->string('code')->unique(); $table->string('name');
            $table->enum('type', ['asset', 'income', 'expense', 'liability']);
            $table->foreignId('student_registration_id')->nullable()->unique()->constrained('program_enrollments')->restrictOnDelete();
            $table->boolean('is_system')->default(false); $table->boolean('is_active')->default(true); $table->timestamps();
        });
        Schema::create('ledger_sequences', function (Blueprint $table) { $table->string('period', 6)->primary(); $table->unsignedBigInteger('next_number')->default(1); });
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id(); $table->string('entry_number')->unique(); $table->date('entry_date'); $table->string('narration');
            $table->enum('entry_type', ['fee_charge', 'discount', 'payment', 'adjustment']); $table->nullableMorphs('reference');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamp('posted_at')->nullable(); $table->timestamps();
        });
        Schema::create('journal_lines', function (Blueprint $table) {
            $table->id(); $table->foreignId('journal_entry_id')->constrained()->restrictOnDelete();
            $table->foreignId('ledger_account_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('debit')->default(0); $table->unsignedBigInteger('credit')->default(0); $table->timestamps();
        });
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            DB::unprepared("CREATE TRIGGER journal_entries_no_update BEFORE UPDATE ON journal_entries WHEN OLD.posted_at IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal entries are immutable'); END");
            DB::unprepared("CREATE TRIGGER journal_entries_no_delete BEFORE DELETE ON journal_entries WHEN OLD.posted_at IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal entries are immutable'); END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_insert BEFORE INSERT ON journal_lines WHEN (SELECT posted_at FROM journal_entries WHERE id = NEW.journal_entry_id) IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal lines are immutable'); END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_update BEFORE UPDATE ON journal_lines WHEN (SELECT posted_at FROM journal_entries WHERE id = OLD.journal_entry_id) IS NOT NULL OR (SELECT posted_at FROM journal_entries WHERE id = NEW.journal_entry_id) IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal lines are immutable'); END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_delete BEFORE DELETE ON journal_lines WHEN (SELECT posted_at FROM journal_entries WHERE id = OLD.journal_entry_id) IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal lines are immutable'); END");
        } elseif ($driver === 'mysql') {
            DB::unprepared("CREATE TRIGGER journal_entries_no_update BEFORE UPDATE ON journal_entries FOR EACH ROW BEGIN IF OLD.posted_at IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal entries are immutable'; END IF; END");
            DB::unprepared("CREATE TRIGGER journal_entries_no_delete BEFORE DELETE ON journal_entries FOR EACH ROW BEGIN IF OLD.posted_at IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal entries are immutable'; END IF; END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_insert BEFORE INSERT ON journal_lines FOR EACH ROW BEGIN IF (SELECT posted_at FROM journal_entries WHERE id = NEW.journal_entry_id) IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal lines are immutable'; END IF; END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_update BEFORE UPDATE ON journal_lines FOR EACH ROW BEGIN IF (SELECT posted_at FROM journal_entries WHERE id = OLD.journal_entry_id) IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal lines are immutable'; END IF; END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_delete BEFORE DELETE ON journal_lines FOR EACH ROW BEGIN IF (SELECT posted_at FROM journal_entries WHERE id = OLD.journal_entry_id) IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal lines are immutable'; END IF; END");
        } elseif ($driver === 'pgsql') {
            DB::unprepared("CREATE FUNCTION protect_posted_journal_entry() RETURNS trigger LANGUAGE plpgsql AS \$\$ BEGIN IF OLD.posted_at IS NOT NULL THEN RAISE EXCEPTION 'Posted journal entries are immutable'; END IF; IF TG_OP = 'DELETE' THEN RETURN OLD; ELSE RETURN NEW; END IF; END; \$\$");
            DB::unprepared("CREATE TRIGGER journal_entries_immutable BEFORE UPDATE OR DELETE ON journal_entries FOR EACH ROW EXECUTE FUNCTION protect_posted_journal_entry()");
            DB::unprepared("CREATE FUNCTION protect_posted_journal_line() RETURNS trigger LANGUAGE plpgsql AS \$\$ BEGIN IF TG_OP <> 'INSERT' AND EXISTS (SELECT 1 FROM journal_entries WHERE id = OLD.journal_entry_id AND posted_at IS NOT NULL) THEN RAISE EXCEPTION 'Posted journal lines are immutable'; END IF; IF TG_OP <> 'DELETE' AND EXISTS (SELECT 1 FROM journal_entries WHERE id = NEW.journal_entry_id AND posted_at IS NOT NULL) THEN RAISE EXCEPTION 'Posted journal lines are immutable'; END IF; IF TG_OP = 'DELETE' THEN RETURN OLD; ELSE RETURN NEW; END IF; END; \$\$");
            DB::unprepared("CREATE TRIGGER journal_lines_immutable BEFORE INSERT OR UPDATE OR DELETE ON journal_lines FOR EACH ROW EXECUTE FUNCTION protect_posted_journal_line()");
        }
        Schema::table('fee_challans', function (Blueprint $table) {
            $table->unsignedBigInteger('ledger_amount')->nullable();
            $table->foreignId('journal_entry_id')->nullable()->constrained('journal_entries')->restrictOnDelete();
            $table->timestamp('paid_at')->nullable();
        });
        foreach ([['FEE-REVENUE', 'Fee Revenue', 'income'], ['FEE-DISCOUNT', 'Fee Discount / Concession', 'expense'], ['BANK-CASH', 'Bank / Cash Collection', 'asset']] as [$code, $name, $type]) {
            DB::table('ledger_accounts')->insert(['code' => $code, 'name' => $name, 'type' => $type, 'is_system' => true, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }
        $old = Menu::withTrashed()->where('slug', 'payment-vouchers')->first();
        if ($old) { DB::table('menu_role')->where('menu_id', $old->id)->delete(); $old->forceDelete(); }
        $finance = Menu::where('slug', 'finance')->first();
        if ($finance) Menu::withTrashed()->firstOrCreate(['slug' => 'student-ledgers'], ['parent_id' => $finance->id, 'name' => 'Student Ledgers', 'route_name' => 'finance.ledgers.index', 'route_pattern' => 'finance.ledgers.*', 'icon' => 'bi-journal-text', 'sort_order' => 10, 'is_active' => true, 'is_visible' => true]);
        app(RbacCacheService::class)->forgetAll();
    }
    public function down(): void {
        if (DB::getDriverName() === 'pgsql') {
            DB::unprepared('DROP TRIGGER IF EXISTS journal_lines_immutable ON journal_lines');
            DB::unprepared('DROP TRIGGER IF EXISTS journal_entries_immutable ON journal_entries');
            DB::unprepared('DROP FUNCTION IF EXISTS protect_posted_journal_line()');
            DB::unprepared('DROP FUNCTION IF EXISTS protect_posted_journal_entry()');
        } else {
            foreach (['journal_lines_no_delete', 'journal_lines_no_update', 'journal_lines_no_insert', 'journal_entries_no_delete', 'journal_entries_no_update'] as $trigger) DB::unprepared('DROP TRIGGER IF EXISTS '.$trigger);
        }
        Schema::table('fee_challans', function (Blueprint $table) { $table->dropConstrainedForeignId('journal_entry_id'); $table->dropColumn(['ledger_amount', 'paid_at']); });
        Schema::dropIfExists('journal_lines'); Schema::dropIfExists('journal_entries'); Schema::dropIfExists('ledger_sequences'); Schema::dropIfExists('ledger_accounts');
    }
};
