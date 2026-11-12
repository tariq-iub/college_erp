<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReligionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $religions = [
            ['id' => 1,  'title' => 'Muslim'],
            ['id' => 2,  'title' => 'Christian'],
            ['id' => 3,  'title' => 'Hindu (Jati)'],
            ['id' => 4,  'title' => 'Ahmadi'],
            ['id' => 5,  'title' => 'Sikh'],
            ['id' => 6,  'title' => 'Parsi (Zoroastrian)'],
            ['id' => 7,  'title' => 'Bahá’í'],
            ['id' => 8,  'title' => 'Buddhist'],
            ['id' => 9,  'title' => 'Kalash'],
            ['id' => 10, 'title' => 'Jain'],
            ['id' => 11, 'title' => 'Jewish'],
            ['id' => 12, 'title' => 'Other'],
            ['id' => 13, 'title' => 'Prefer not to say'],
        ];

        $rows = [];

        foreach ($religions as $religion) {
            $rows[] = [
                'id' => $religion['id'],
                'title' => $religion['title'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('religions')->upsert(
            $rows,
            ['id'],
            ['title', 'updated_at']
        );
    }
}
