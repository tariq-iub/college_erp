<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('reference');
            $table->string('entry_number')->unique();
            $table->date('entry_date');
            $table->string('narration');
            $table->string('entry_type', 32);
            $table->unsignedTinyInteger('semester_number')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
        });

        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            DB::unprepared("CREATE TRIGGER journal_entries_no_update BEFORE UPDATE ON journal_entries WHEN OLD.posted_at IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal entries are immutable'); END");
            DB::unprepared("CREATE TRIGGER journal_entries_no_delete BEFORE DELETE ON journal_entries WHEN OLD.posted_at IS NOT NULL BEGIN SELECT RAISE(ABORT, 'Posted journal entries are immutable'); END");
        } elseif ($driver === 'mysql') {
            DB::unprepared("CREATE TRIGGER journal_entries_no_update BEFORE UPDATE ON journal_entries FOR EACH ROW BEGIN IF OLD.posted_at IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal entries are immutable'; END IF; END");
            DB::unprepared("CREATE TRIGGER journal_entries_no_delete BEFORE DELETE ON journal_entries FOR EACH ROW BEGIN IF OLD.posted_at IS NOT NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Posted journal entries are immutable'; END IF; END");
        } elseif ($driver === 'pgsql') {
            DB::unprepared("CREATE FUNCTION protect_posted_journal_entry() RETURNS trigger LANGUAGE plpgsql AS \$\$ BEGIN IF OLD.posted_at IS NOT NULL THEN RAISE EXCEPTION 'Posted journal entries are immutable'; END IF; IF TG_OP = 'DELETE' THEN RETURN OLD; ELSE RETURN NEW; END IF; END; \$\$");
            DB::unprepared("CREATE TRIGGER journal_entries_immutable BEFORE UPDATE OR DELETE ON journal_entries FOR EACH ROW EXECUTE FUNCTION protect_posted_journal_entry()");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
        if (DB::getDriverName() === 'pgsql') {
            DB::unprepared('DROP FUNCTION IF EXISTS protect_posted_journal_entry()');
        }
    }
};
