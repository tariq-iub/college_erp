<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasColumn('students', 'user_id')) {
            $seen = [];
            foreach (DB::table('students')->whereNotNull('user_id')->select('user_id')->cursor() as $row) {
                $id = (string) $row->user_id;
                if (! preg_match('/^[1-9][0-9]*$/', $id) || isset($seen[$id]) || ! DB::table('users')->where('id', $id)->exists()) {
                    throw new RuntimeException('Existing student user links must be valid and unique before installing the student portal.');
                }
                $seen[$id] = true;
            }
            Schema::table('students', function (Blueprint $table) { $table->unsignedBigInteger('user_id')->nullable()->change(); });
            Schema::table('students', function (Blueprint $table) { $table->unique('user_id'); $table->foreign('user_id')->references('id')->on('users')->nullOnDelete(); });
        } else {
            Schema::table('students', function (Blueprint $table) { $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete(); });
        }
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id(); $table->string('ticket_number')->unique();
            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('category'); $table->string('subject'); $table->text('description');
            $table->string('priority')->default('medium'); $table->string('status')->default('open'); $table->timestamps();
            $table->index(['student_id', 'created_at']);
        });
        Schema::create('support_ticket_replies', function (Blueprint $table) {
            $table->id(); $table->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete(); $table->text('message'); $table->timestamps();
        });
        Schema::create('support_ticket_sequences', function (Blueprint $table) { $table->unsignedSmallInteger('year')->primary(); $table->unsignedInteger('last_number')->default(0); });
    }
    public function down(): void {
        Schema::dropIfExists('support_ticket_replies'); Schema::dropIfExists('support_tickets'); Schema::dropIfExists('support_ticket_sequences');
        Schema::table('students', function (Blueprint $table) { $table->dropForeign(['user_id']); $table->dropUnique(['user_id']); });
        Schema::table('students', function (Blueprint $table) { $table->string('user_id')->nullable()->change(); });
    }
};
