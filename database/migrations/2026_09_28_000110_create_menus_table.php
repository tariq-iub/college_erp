<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $t) {
            $t->id();
            $t->foreignId('parent_id')->nullable()->constrained('menus')->nullOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('route_name')->nullable();
            $t->string('route_pattern')->nullable()->index();
            $t->json('route_parameters')->nullable();
            $t->string('icon')->nullable();
            $t->unsignedInteger('sort_order')->default(0)->index();
            $t->boolean('is_active')->default(true)->index();
            $t->boolean('is_visible')->default(true)->index();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['parent_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
