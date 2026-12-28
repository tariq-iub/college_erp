<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_rules', function (Blueprint $table) {
            $table->id();
            $table->string('borrower_type', 10)->unique();
            $table->unsignedSmallInteger('loan_days');
            $table->unsignedSmallInteger('max_books');
            $table->unsignedSmallInteger('max_renewals');
            $table->unsignedInteger('fine_per_day')->default(0);
            $table->timestamps();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('library_rules')->insert([
            ['borrower_type' => 'student', 'loan_days' => 14, 'max_books' => 2, 'max_renewals' => 1, 'fine_per_day' => 10] + $stamp,
            ['borrower_type' => 'employee', 'loan_days' => 30, 'max_books' => 5, 'max_renewals' => 2, 'fine_per_day' => 0] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('library_rules');
    }
};
