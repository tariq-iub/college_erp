<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_document_types', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('employee_document_types')->insert([
            ['title' => 'CNIC Copy', 'sort_order' => 1, 'is_active' => true] + $stamp,
            ['title' => 'CV / Resume', 'sort_order' => 2, 'is_active' => true] + $stamp,
            ['title' => 'Academic Degrees and Transcripts', 'sort_order' => 3, 'is_active' => true] + $stamp,
            ['title' => 'Appointment Letter', 'sort_order' => 4, 'is_active' => true] + $stamp,
            ['title' => 'Experience Certificates', 'sort_order' => 5, 'is_active' => true] + $stamp,
            ['title' => 'Passport Photo', 'sort_order' => 6, 'is_active' => true] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_document_types');
    }
};
