<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_bands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_scheme_id')->constrained('grade_schemes')->cascadeOnDelete();
            $table->string('grade', 10);
            $table->decimal('min_percentage', 5, 2);
            $table->decimal('grade_points', 4, 2);
            $table->boolean('is_passing');
            $table->unique(['grade_scheme_id', 'grade']);
            $table->unique(['grade_scheme_id', 'min_percentage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_bands');
    }
};
