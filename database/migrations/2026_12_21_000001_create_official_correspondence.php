<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('settings', fn (Blueprint $table) => $table->longText('value')->nullable()->change());
        Schema::create('official_letter_sequences', function (Blueprint $table) { $table->unsignedInteger('year')->primary(); $table->unsignedInteger('next_number')->default(1); });
        Schema::create('official_letters', function (Blueprint $table) {
            $table->id(); $table->string('reference_number')->unique(); $table->date('letter_date'); $table->string('category'); $table->string('status')->default('draft');
            $table->string('to_name'); $table->string('to_designation')->nullable(); $table->string('to_organization')->nullable(); $table->text('to_address')->nullable(); $table->string('to_email')->nullable();
            $table->string('from_name'); $table->string('from_designation')->nullable(); $table->string('from_department')->nullable();
            $table->string('subject'); $table->longText('content'); $table->text('cc')->nullable(); $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_sent_at')->nullable(); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('official_letter_attachments', function (Blueprint $table) {
            $table->id(); $table->foreignId('official_letter_id')->constrained()->cascadeOnDelete(); $table->string('path'); $table->string('original_name'); $table->string('mime_type'); $table->timestamps();
        });
        Schema::create('official_letter_logs', function (Blueprint $table) {
            $table->id(); $table->foreignId('official_letter_id')->constrained()->cascadeOnDelete(); $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('recipient_email'); $table->text('cc_emails')->nullable(); $table->string('email_subject'); $table->text('email_body')->nullable();
            $table->boolean('included_attachments')->default(true); $table->string('status'); $table->text('error_message')->nullable(); $table->timestamp('sent_at'); $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('official_letter_logs'); Schema::dropIfExists('official_letter_attachments'); Schema::dropIfExists('official_letters'); Schema::dropIfExists('official_letter_sequences');
        // Do not narrow settings.value: saved templates may exceed TEXT capacity.
    }
};
