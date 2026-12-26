<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('session_programs', function (Blueprint $table) {
            $table->timestamp('plan_locked_at')->nullable();
            $table->foreignId('plan_locked_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('session_programs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('plan_locked_by');
            $table->dropColumn('plan_locked_at');
        });
    }
};
