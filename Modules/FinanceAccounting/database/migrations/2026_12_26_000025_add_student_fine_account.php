<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('ledger_accounts')->insertOrIgnore(['code' => 'STUDENT-FINE', 'name' => 'Library and Other Fines', 'type' => 'income', 'is_system' => true, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
    }

    public function down(): void
    {
        if (DB::table('ledger_postings')->whereIn('purpose', ['scholarship', 'student_fine'])->exists()) throw new RuntimeException('Cannot roll back while scholarships or fines are on the ledger.');
        DB::table('ledger_accounts')->where('code', 'STUDENT-FINE')->delete();
    }
};
