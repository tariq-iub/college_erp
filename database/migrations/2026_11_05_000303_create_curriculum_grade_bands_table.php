<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_grade_bands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_version_id')->constrained('program_template_versions')->restrictOnDelete();
            $table->string('grade',20);
            $table->decimal('min_percentage',5,2);
            $table->decimal('grade_points',4,2);
            $table->boolean('is_passing');
            $table->timestamps();
            $table->unique(['template_version_id','grade']);
            $table->unique(['template_version_id','min_percentage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_grade_bands');
    }
};
