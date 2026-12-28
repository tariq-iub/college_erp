<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alert_templates', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20)->unique();
            $table->string('body', 1000);
            $table->string('whatsapp_template', 40)->nullable();
            $table->timestamps();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('alert_templates')->insert([
            ['kind' => 'fee_dues', 'body' => 'Dear {{name}}, fees of {{amount}} are overdue for roll number {{roll_number}}. Please pay soon. {{institution}}'] + $stamp,
            ['kind' => 'attendance', 'body' => 'Dear {{name}}, your attendance is below {{limit}}% in {{courses}}. Please attend classes regularly. {{institution}}'] + $stamp,
            ['kind' => 'results', 'body' => 'Dear {{name}}, the result of {{exam}} is published. Sign in to the student portal to see it. {{institution}}'] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_templates');
    }
};
