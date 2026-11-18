<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('session_programs')) {
            Schema::table('session_programs', function (Blueprint $table) {
                if (!Schema::hasColumn('session_programs', 'university_id')) {
                    $table->foreignId('university_id')->nullable()->constrained('universities')->nullOnDelete();
                }
                if (!Schema::hasColumn('session_programs', 'allowed_seats')) {
                    $table->unsignedInteger('allowed_seats')->default(0);
                }
                if (!Schema::hasColumn('session_programs', 'remarks')) {
                    $table->text('remarks')->nullable();
                }
            });
            return;
        }

        Schema::create('session_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_id')->constrained('programs')->restrictOnDelete();
            $table->foreignId('university_id')
                ->nullable()
                ->constrained('universities')
                ->nullOnDelete();

            $table->unsignedInteger('allowed_seats')
                ->default(0);

            $table->text('remarks')
                ->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['academic_session_id', 'program_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_programs');
    }
};
