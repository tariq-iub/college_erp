<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('student_document_types', 'sort_order')) return;
        Schema::table('student_document_types', function (Blueprint $table) { $table->unsignedInteger('sort_order')->default(0)->index(); });
        foreach (DB::table('student_document_types')->orderBy('title')->orderBy('id')->pluck('id') as $index => $id) {
            DB::table('student_document_types')->where('id', $id)->update(['sort_order' => $index + 1]);
        }
    }
    public function down(): void
    {
        // The original table migration owns this column for fresh installations.
    }
};
