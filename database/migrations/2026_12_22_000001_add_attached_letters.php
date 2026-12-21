<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('official_letters', function (Blueprint $table) {
            $table->string('source_type')->default('created')->after('status');
            $table->longText('content')->nullable()->change();
        });
        Schema::table('official_letter_attachments', fn (Blueprint $table) => $table->string('kind')->default('enclosure')->index());
    }
    public function down(): void
    {
        Schema::table('official_letter_attachments', fn (Blueprint $table) => $table->dropColumn('kind'));
        Schema::table('official_letters', function (Blueprint $table) {
            $table->dropColumn('source_type');
            // Retain nullable content because existing attached letters may have no body.
        });
    }
};
