<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('genders')->upsert(
            [
                ['id' => 1, 'title' => 'Male',   'created_at' => $now, 'updated_at' => $now],
                ['id' => 2, 'title' => 'Female', 'created_at' => $now, 'updated_at' => $now],
                ['id' => 3, 'title' => 'Other',  'created_at' => $now, 'updated_at' => $now],
            ],
            ['id'],
            ['title', 'updated_at']
        );
    }
}
