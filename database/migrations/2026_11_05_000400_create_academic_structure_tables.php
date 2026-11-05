<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('academic_years', function(Blueprint $t) { $t->id(); $t->foreignId('institution_id')->constrained()->restrictOnDelete(); $t->string('name',100); $t->date('starts_on'); $t->date('ends_on'); $t->timestamps(); $t->unique(['institution_id','name']); });
  Schema::create('academic_cohorts', function(Blueprint $t) { $t->id(); $t->foreignId('academic_year_id')->constrained('academic_years')->restrictOnDelete(); $t->foreignId('template_version_id')->constrained('program_template_versions')->restrictOnDelete(); $t->string('code',50); $t->string('name',200); $t->timestamps(); $t->unique(['academic_year_id','code']); });
  Schema::create('academic_semester_schedules', function(Blueprint $t) { $t->id(); $t->foreignId('academic_cohort_id')->constrained('academic_cohorts')->restrictOnDelete(); $t->foreignId('academic_year_id')->constrained('academic_years')->restrictOnDelete(); $t->foreignId('curriculum_semester_id')->constrained('curriculum_semesters')->restrictOnDelete(); $t->date('starts_on'); $t->date('ends_on'); $t->timestamps(); $t->unique(['academic_cohort_id','curriculum_semester_id'],'academic_cohort_semester_unique'); });
 }
 public function down(): void { Schema::dropIfExists('academic_semester_schedules'); Schema::dropIfExists('academic_cohorts'); Schema::dropIfExists('academic_years'); }
};
