<?php

use Illuminate\Database\Migrations\Migration;
use Modules\IdentityAccess\Models\Menu;

return new class extends Migration
{
    public function up(): void
    {
        $menu = Menu::withTrashed()->where('slug', 'students')->where('route_name', 'students.wizard.create')->first();
        if ($menu) {
            $menu->update(['route_name' => 'students.wizard.index']);
        }
    }

    public function down(): void
    {
        $menu = Menu::withTrashed()->where('slug', 'students')->where('route_name', 'students.wizard.index')->first();
        if ($menu) {
            $menu->update(['route_name' => 'students.wizard.create']);
        }
    }
};
