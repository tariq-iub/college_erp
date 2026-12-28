<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->unsignedSmallInteger('days_per_year')->nullable();
            $table->boolean('is_paid')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('leave_types')->insert([
            ['name' => 'Casual Leave', 'is_paid' => true, 'days_per_year' => 12, 'is_active' => true] + $stamp,
            ['name' => 'Medical Leave', 'is_paid' => true, 'days_per_year' => 10, 'is_active' => true] + $stamp,
            ['name' => 'Unpaid Leave', 'is_paid' => false, 'days_per_year' => null, 'is_active' => true] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_types');
    }
};
