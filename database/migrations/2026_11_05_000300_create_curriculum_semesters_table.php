<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_version_id')->constrained('program_template_versions')->restrictOnDelete();
            $table->unsignedSmallInteger('number');
            $table->string('name',100);
            $table->timestamps();
            $table->unique(['template_version_id','number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_semesters');
    }
};
