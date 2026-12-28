<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('official_letters', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->date('letter_date');
            $table->string('category');
            $table->string('to_name');
            $table->string('to_designation')->nullable();
            $table->string('to_organization')->nullable();
            $table->text('to_address')->nullable();
            $table->string('to_email')->nullable();
            $table->string('from_name');
            $table->string('from_designation')->nullable();
            $table->string('from_department')->nullable();
            $table->string('subject');
            $table->longText('content')->nullable();
            $table->text('cc')->nullable();
            $table->string('status')->default('draft');
            $table->string('source_type')->default('created');
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_sent_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('official_letters');
    }
};
