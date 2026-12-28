<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->decimal('final_pass_percentage', 5, 2)->nullable();
            $table->unsignedTinyInteger('max_supply_courses')->nullable();
            $table->string('repeat_rule', 10)->default('best');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_schemes');
    }
};
