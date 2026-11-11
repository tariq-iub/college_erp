<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('program_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('bootstrap_class')->nullable();
            $table->timestamps();
        });
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });
        Schema::create('fee_heads', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('fee_templates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('remarks')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('fee_template_heads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_template_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fee_head_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_refundable')->default(false);
            $table->boolean('is_optional')->default(false);
            $table->timestamps();
            $table->unique(['fee_template_id', 'fee_head_id']);
        });
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->unique();
            $table->string('title');
            $table->foreignId('program_level_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('faculty_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('fee_template_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('duration')->nullable();
            $table->enum('duration_unit', ['semester', 'year'])->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
        Schema::dropIfExists('fee_template_heads');
        Schema::dropIfExists('fee_templates');
        Schema::dropIfExists('fee_heads');
        Schema::dropIfExists('faculties');
        Schema::dropIfExists('program_levels');
    }
};
