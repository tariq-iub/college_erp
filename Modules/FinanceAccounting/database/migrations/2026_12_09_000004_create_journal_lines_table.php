<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_entry_id')->constrained()->restrictOnDelete();
            $table->foreignId('ledger_account_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('debit')->default(0);
            $table->unsignedBigInteger('credit')->default(0);
            $table->timestamps();
        });

        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            DB::unprepared("CREATE TRIGGER journal_lines_no_insert BEFORE INSERT ON journal_lines WHEN (SELECT posted_at FROM journal_entries WHERE id = NEW.journal_entry_id) IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal lines are immutable'); END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_update BEFORE UPDATE ON journal_lines WHEN (SELECT posted_at FROM journal_entries WHERE id = OLD.journal_entry_id) IS NOT NULL OR (SELECT posted_at FROM journal_entries WHERE id = NEW.journal_entry_id) IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal lines are immutable'); END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_delete BEFORE DELETE ON journal_lines WHEN (SELECT posted_at FROM journal_entries WHERE id = OLD.journal_entry_id) IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal lines are immutable'); END");
        } elseif ($driver === 'mysql') {
            DB::unprepared("CREATE TRIGGER journal_lines_no_insert BEFORE INSERT ON journal_lines FOR EACH ROW BEGIN IF (SELECT posted_at FROM journal_entries WHERE id = NEW.journal_entry_id) IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal lines are immutable'; END IF; END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_update BEFORE UPDATE ON journal_lines FOR EACH ROW BEGIN IF (SELECT posted_at FROM journal_entries WHERE id = OLD.journal_entry_id) IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal lines are immutable'; END IF; END");
            DB::unprepared("CREATE TRIGGER journal_lines_no_delete BEFORE DELETE ON journal_lines FOR EACH ROW BEGIN IF (SELECT posted_at FROM journal_entries WHERE id = OLD.journal_entry_id) IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal lines are immutable'; END IF; END");
        } elseif ($driver === 'pgsql') {
            DB::unprepared("CREATE FUNCTION protect_posted_journal_line() RETURNS trigger LANGUAGE plpgsql AS \$\$ BEGIN IF TG_OP <> 'INSERT' AND EXISTS (SELECT 1 FROM journal_entries WHERE id = OLD.journal_entry_id AND posted_at IS NOT NULL) THEN RAISE EXCEPTION 'Posted journal lines are immutable'; END IF; IF TG_OP <> 'DELETE' AND EXISTS (SELECT 1 FROM journal_entries WHERE id = NEW.journal_entry_id AND posted_at IS NOT NULL) THEN RAISE EXCEPTION 'Posted journal lines are immutable'; END IF; IF TG_OP = 'DELETE' THEN RETURN OLD; ELSE RETURN NEW; END IF; END; \$\$");
            DB::unprepared("CREATE TRIGGER journal_lines_immutable BEFORE INSERT OR UPDATE OR DELETE ON journal_lines FOR EACH ROW EXECUTE FUNCTION protect_posted_journal_line()");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_lines');
        if (DB::getDriverName() === 'pgsql') {
            DB::unprepared('DROP FUNCTION IF EXISTS protect_posted_journal_line()');
        }
    }
};
