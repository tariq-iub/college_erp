<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\RbacCacheService;

return new class extends Migration
{
    public function up(): void
    {
        // One row. Text columns hold encrypted values.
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

        Schema::create('alert_templates', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20)->unique();
            $table->string('body', 1000);
            $table->string('whatsapp_template', 40)->nullable();
            $table->timestamps();
        });

        Schema::create('alert_batches', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20);
            $table->string('channel', 10);
            $table->string('contact', 10);
            $table->string('title');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Registrations belong to Finance, so their IDs carry no foreign key here.
        Schema::create('alert_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('alert_batches')->restrictOnDelete();
            $table->unsignedBigInteger('registration_id')->index();
            $table->string('name');
            $table->string('phone', 20);
            $table->text('body');
            $table->json('variables');
            $table->string('status', 10)->default('pending');
            $table->string('reference', 100)->nullable();
            $table->string('error')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->index(['batch_id', 'status']);
        });

        DB::table('alert_settings')->insert(['sms_driver' => 'test', 'whatsapp_driver' => 'test', 'created_at' => now(), 'updated_at' => now()]);
        foreach ([
            'fee_dues' => 'Dear {{name}}, fees of {{amount}} are overdue for roll number {{roll_number}}. Please pay soon. {{institution}}',
            'attendance' => 'Dear {{name}}, your attendance is below {{limit}}% in {{courses}}. Please attend classes regularly. {{institution}}',
            'results' => 'Dear {{name}}, the result of {{exam}} is published. Sign in to the student portal to see it. {{institution}}',
        ] as $kind => $body) DB::table('alert_templates')->insert(['kind' => $kind, 'body' => $body, 'created_at' => now(), 'updated_at' => now()]);

        $administration = Menu::withTrashed()->firstOrCreate(['slug' => 'administration'], ['name' => 'Administration', 'icon' => 'bi-shield-lock', 'sort_order' => 90, 'is_active' => true, 'is_visible' => true])->id;
        $menus = [
            $this->menu('alerts', 'SMS and WhatsApp Alerts', 'alerts.messages', 'bi-chat-dots', 60, $administration),
            $this->menu('alert-settings', 'Alert Settings', 'alerts.settings', 'bi-sliders', 61, $administration),
        ];
        Role::whereIn('slug', array_values(array_unique([config('rbac.super_admin_slug'), 'administrator'])))->get()->each(fn (Role $role) => $role->menus()->syncWithoutDetaching($menus));
        app(RbacCacheService::class)->forgetAll();
    }

    public function down(): void
    {
        foreach (['alert_messages', 'alert_batches', 'alert_templates', 'alert_settings'] as $table) Schema::dropIfExists($table);
        Menu::withTrashed()->whereIn('slug', ['alerts', 'alert-settings'])->get()->each(function (Menu $menu) {
            DB::table('menu_role')->where('menu_id', $menu->id)->delete();
            $menu->forceDelete();
        });
        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, string $route, string $icon, int $sort, int $parentId): int
    {
        Menu::onlyTrashed()->where('slug', $slug)->first()?->restore();

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parentId, 'name' => $name, 'route_name' => "{$route}.index", 'route_pattern' => "{$route}.*",
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $sort, 'is_active' => true, 'is_visible' => true,
        ])->id;
    }
};
