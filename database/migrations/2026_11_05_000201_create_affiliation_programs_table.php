<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliation_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliation_id')->constrained()->restrictOnDelete();
            $table->string('code', 50);
            $table->string('name', 200);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['affiliation_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliation_programs');
    }
};
