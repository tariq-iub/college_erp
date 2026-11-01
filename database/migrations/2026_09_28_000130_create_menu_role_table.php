<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {Schema::create('menu_role',function(Blueprint $t){$t->id();$t->foreignId('menu_id')->constrained()->cascadeOnDelete();$t->foreignId('role_id')->constrained()->cascadeOnDelete();$t->timestamps();$t->unique(['menu_id','role_id']);$t->index(['role_id','menu_id']);});}
 public function down(): void {Schema::dropIfExists('menu_role');}
};
