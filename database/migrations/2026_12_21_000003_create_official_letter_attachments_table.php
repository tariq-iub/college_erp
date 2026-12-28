<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('official_letter_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('official_letter_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type');
            $table->string('kind')->default('enclosure')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('official_letter_attachments');
    }
};
