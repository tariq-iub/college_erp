<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_components', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('kind', 10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('salary_components')->insert([
            ['name' => 'House Rent Allowance', 'kind' => 'allowance', 'is_active' => true] + $stamp,
            ['name' => 'Medical Allowance', 'kind' => 'allowance', 'is_active' => true] + $stamp,
            ['name' => 'Conveyance Allowance', 'kind' => 'allowance', 'is_active' => true] + $stamp,
            ['name' => 'Income Tax', 'kind' => 'deduction', 'is_active' => true] + $stamp,
            ['name' => 'Provident Fund', 'kind' => 'deduction', 'is_active' => true] + $stamp,
            ['name' => 'EOBI', 'kind' => 'deduction', 'is_active' => true] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_components');
    }
};
