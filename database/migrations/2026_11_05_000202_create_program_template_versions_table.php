<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_template_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliation_program_id')->constrained('affiliation_programs')->restrictOnDelete();
            $table->unsignedInteger('version');
            $table->string('title', 200);
            $table->unsignedSmallInteger('duration_months');
            $table->unsignedSmallInteger('term_count');
            $table->unsignedSmallInteger('credit_hours');
            $table->text('requirements')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->unique(['affiliation_program_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_template_versions');
    }
};
