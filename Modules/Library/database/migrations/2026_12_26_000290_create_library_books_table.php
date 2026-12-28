<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_books', function (Blueprint $table) {
            $table->id();
            $table->string('title')->index();
            $table->string('author')->nullable();
            $table->string('isbn', 20)->nullable()->index();
            $table->string('category', 100)->nullable();
            $table->string('publisher')->nullable();
            $table->string('edition', 50)->nullable();
            $table->string('shelf', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_books');
    }
};
