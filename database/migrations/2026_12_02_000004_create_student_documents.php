<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_document_types', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_document_type_id')->constrained('student_document_types')->restrictOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type');
            $table->timestamps();
            $table->unique(['student_id', 'student_document_type_id']);
        });
        foreach (['CNIC Front', 'CNIC Back', 'Domicile', 'Affidavit', 'NOC'] as $index => $title) {
            DB::table('student_document_types')->insert(['title' => $title, 'sort_order' => $index + 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }
        $library = Menu::where('slug', 'data-library')->first();
        if ($library)
            Menu::withTrashed()->firstOrCreate(['slug' => 'student-document-types'], ['parent_id' => $library->id, 'name' => 'Student Documents', 'route_name' => 'student-document-types.index', 'route_pattern' => 'student-document-types.*', 'icon' => 'bi-file-earmark-text', 'sort_order' => 80, 'is_active' => true, 'is_visible' => true]);
        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        Schema::dropIfExists('student_documents');
        Schema::dropIfExists('student_document_types');
    }
};
