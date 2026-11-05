<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('curriculum_semesters', function (Blueprint $t) { $t->id(); $t->foreignId('template_version_id')->constrained('program_template_versions')->restrictOnDelete(); $t->unsignedSmallInteger('number'); $t->string('name',100); $t->timestamps(); $t->unique(['template_version_id','number']); });
  Schema::create('curriculum_courses', function (Blueprint $t) { $t->id(); $t->foreignId('semester_id')->constrained('curriculum_semesters')->restrictOnDelete(); $t->string('code',50); $t->string('title',200); $t->decimal('credit_hours',5,2); $t->string('type',30); $t->decimal('pass_percentage',5,2); $t->timestamps(); $t->unique(['semester_id','code']); });
  Schema::create('curriculum_assessments', function (Blueprint $t) { $t->id(); $t->foreignId('course_id')->constrained('curriculum_courses')->restrictOnDelete(); $t->string('name',100); $t->decimal('max_marks',7,2); $t->decimal('pass_marks',7,2)->nullable(); $t->timestamps(); $t->unique(['course_id','name']); });
  Schema::create('curriculum_grade_bands', function (Blueprint $t) { $t->id(); $t->foreignId('template_version_id')->constrained('program_template_versions')->restrictOnDelete(); $t->string('grade',20); $t->decimal('min_percentage',5,2); $t->decimal('grade_points',4,2); $t->boolean('is_passing'); $t->timestamps(); $t->unique(['template_version_id','grade']); $t->unique(['template_version_id','min_percentage']); });
 }
 public function down(): void { Schema::dropIfExists('curriculum_grade_bands'); Schema::dropIfExists('curriculum_assessments'); Schema::dropIfExists('curriculum_courses'); Schema::dropIfExists('curriculum_semesters'); }
};
