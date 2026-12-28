<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alert_settings', function (Blueprint $table) {
            $table->id();
            $table->string('sms_driver', 10)->default('test');
            $table->string('whatsapp_driver', 10)->default('test');
            $table->string('twilio_sid', 40)->nullable();
            $table->text('twilio_token')->nullable();
            $table->string('twilio_sms_from', 40)->nullable();
            $table->string('twilio_whatsapp_from', 20)->nullable();
            $table->string('http_url')->nullable();
            $table->string('http_number_field', 50)->nullable();
            $table->string('http_message_field', 50)->nullable();
            $table->text('http_parameters')->nullable();
            $table->string('http_success_text', 100)->nullable();
            $table->timestamps();
        });

        $stamp = ['created_at' => now(), 'updated_at' => now()];
        DB::table('alert_settings')->insert([
            ['sms_driver' => 'test', 'whatsapp_driver' => 'test'] + $stamp,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_settings');
    }
};
