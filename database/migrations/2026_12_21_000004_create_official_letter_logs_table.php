<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('official_letter_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('official_letter_id')->constrained()->cascadeOnDelete();
            $table->string('recipient_email');
            $table->text('cc_emails')->nullable();
            $table->string('email_subject');
            $table->text('email_body')->nullable();
            $table->text('error_message')->nullable();
            $table->boolean('included_attachments')->default(true);
            $table->string('status');
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sent_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('official_letter_logs');
    }
};
