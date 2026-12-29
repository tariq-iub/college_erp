<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Services\RbacCacheService;

class StudentPortalMenuSeeder extends Seeder
{
    public function run(): void
    {
        $this->menu('student-portal-dashboard', 'Dashboard', 'student.dashboard', 'student.dashboard', 'bi-grid-1x2', 10);
        $parent = $this->menu('student-portal-apps', 'My Apps', null, null, 'bi-grid', 12);
        $this->menu('student-portal-classes', 'Classes', 'student.classes.index', 'student.classes.*', 'bi-easel', 5, $parent);
        foreach ([
            ['student-portal-account', 'Account', 'my-account.show', 'my-account.*', 'bi-person-circle'],
            ['student-portal-ledger', 'Fee Ledger', 'student.ledger', 'student.ledger*', 'bi-journal-text'],
            ['student-portal-challans', 'Challans', 'student.challans.index', 'student.challans.*', 'bi-receipt'],
            ['student-portal-study-plan', 'Study Plan', 'student.study-plan', 'student.study-plan*', 'bi-journal-bookmark'],
            ['student-portal-results', 'Results', 'student.results', 'student.results', 'bi-award'],
            ['student-portal-tickets', 'Support Tickets', 'student.tickets.index', 'student.tickets.*', 'bi-chat-dots'],
            ['student-portal-announcements', 'News & Announcements', 'student.announcements.index', 'student.announcements.*', 'bi-megaphone'],
        ] as $index => [$slug, $name, $route, $pattern, $icon]) {
            $this->menu($slug, $name, $route, $pattern, $icon, ($index + 1) * 10, $parent);
        }
        app(RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, ?string $route, ?string $pattern, string $icon, int $order, ?Menu $parent = null): Menu
    {
        $existing = Menu::withTrashed()->where('slug', $slug)->first();
        if ($existing?->trashed()) return $existing;
        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parent?->trashed() ? $existing?->parent_id : $parent?->id,
            'name' => $name, 'route_name' => $route, 'route_pattern' => $pattern,
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $order,
            'is_active' => $existing?->is_active ?? true, 'is_visible' => $existing?->is_visible ?? true,
        ]);
    }
}
