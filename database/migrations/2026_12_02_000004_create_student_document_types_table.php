<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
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

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('student_document_types')->insert([
            ['title' => 'CNIC Front', 'sort_order' => 1, 'is_active' => true] + $stamp,
            ['title' => 'CNIC Back', 'sort_order' => 2, 'is_active' => true] + $stamp,
            ['title' => 'Domicile', 'sort_order' => 3, 'is_active' => true] + $stamp,
            ['title' => 'Affidavit', 'sort_order' => 4, 'is_active' => true] + $stamp,
            ['title' => 'NOC', 'sort_order' => 5, 'is_active' => true] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('student_document_types');
    }
};
