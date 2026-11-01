<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {Schema::create(config('activitylog.table_name','activity_log'),function(Blueprint $t){$t->bigIncrements('id');$t->string('log_name')->nullable()->index();$t->text('description');$t->nullableMorphs('subject','subject');$t->nullableMorphs('causer','causer');$t->string('event')->nullable()->index();$t->json('properties')->nullable();$t->uuid('batch_uuid')->nullable();$t->timestamps();$t->index('created_at');});}
 public function down(): void {Schema::dropIfExists(config('activitylog.table_name','activity_log'));}
};
