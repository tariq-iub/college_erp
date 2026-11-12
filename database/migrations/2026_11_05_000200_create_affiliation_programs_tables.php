<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('affiliations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('institution_id')->constrained()->restrictOnDelete();
            $t->string('university_name', 200);
            $t->string('code', 50);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['institution_id', 'code']);
        });
        Schema::create('affiliation_programs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('affiliation_id')->constrained()->restrictOnDelete();
            $t->string('code', 50);
            $t->string('name', 200);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['affiliation_id', 'code']);
        });
        Schema::create('program_template_versions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('affiliation_program_id')->constrained('affiliation_programs')->restrictOnDelete();
            $t->unsignedInteger('version');
            $t->string('title', 200);
            $t->unsignedSmallInteger('duration_months');
            $t->unsignedSmallInteger('term_count');
            $t->unsignedSmallInteger('credit_hours');
            $t->text('requirements')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
            $t->unique(['affiliation_program_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_template_versions');
        Schema::dropIfExists('affiliation_programs');
        Schema::dropIfExists('affiliations');
    }
};
