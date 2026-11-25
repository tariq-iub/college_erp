<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Models\Menu;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('students', 'deleted_at')) {
            Schema::table('students', fn (Blueprint $table) => $table->softDeletes());
        }

        $menu = Menu::withTrashed()->where('slug', 'students')
            ->whereIn('route_name', ['students.wizard.index', 'students.wizard.create'])->first();
        if ($menu) {
            $menu->update(['route_name' => 'students.index', 'route_pattern' => 'students.*']);
        }
    }

    public function down(): void
    {
        // Preserve student deletion history and menu access.
    }
};
