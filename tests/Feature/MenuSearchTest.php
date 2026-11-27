<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Services\MenuService;
use Tests\TestCase;

class MenuSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_preserves_ancestors_and_filters_unrelated_menus(): void
    {
        $parent = Menu::create(['name' => 'Test Parent', 'slug' => 'test-search-parent']);
        Menu::create(['name' => 'Test University', 'slug' => 'test-search-university', 'parent_id' => $parent->id, 'route_name' => 'test.unique-university.index']);
        Menu::create(['name' => 'Test Fee', 'slug' => 'test-search-fee', 'parent_id' => $parent->id]);
        Menu::create(['name' => 'Test Students', 'slug' => 'test-search-students']);

        $service = app(MenuService::class);
        $results = $service->fullTree('UNIQUE-UNIVERSITY.INDEX');
        $this->assertCount(1, $results);
        $this->assertSame('Test Parent', $results[0]['name']);
        $this->assertCount(1, $results[0]['children']);
        $this->assertSame('Test University', $results[0]['children'][0]['name']);
        $this->assertCount(0, $service->fullTree('no such menu'));
        $this->assertTrue($service->fullTree()->contains(fn ($node) => $node['name'] === 'Test Students'));
    }
}
