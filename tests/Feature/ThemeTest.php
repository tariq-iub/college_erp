<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_theme_is_set_before_any_stylesheet_and_every_brand_asset_exists(): void
    {
        foreach ([$this->get(route('login'))->assertOk(), $this->get('/a-page-that-does-not-exist')->assertNotFound()] as $page) {
            $html = $page->getContent();
            $this->assertStringContainsString("setAttribute('data-theme'", $html);
            $this->assertLessThan(strpos($html, 'rel="stylesheet"'), strpos($html, "setAttribute('data-theme'"));
            $this->assertStringContainsString('aria-label="CampusOne"', $html);
            preg_match_all('#/(assets/[^"?]+)#', $html, $files);
            foreach (array_unique($files[1]) as $file) $this->assertFileExists(public_path($file));
        }
    }

    public function test_sign_in_pages_show_one_lockup_with_the_institution_name_when_it_is_set(): void
    {
        foreach (['login', 'password.request'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('auth-lockup')->assertDontSee('auth-lockup-name')->assertDontSee('auth-institution');
        }

        \Modules\DataLibrary\Models\Institution::create(['name' => 'Mehran Institute of Health Sciences', 'is_active' => true]);
        $this->app->forgetInstance(\Modules\Settings\Services\SettingsService::class);
        foreach (['login', 'password.request'] as $route) {
            // One lockup in the side panel and one in the form panel, which replace each other by screen width.
            $this->assertSame(2, substr_count($this->get(route($route))->assertOk()->getContent(), 'Mehran Institute of Health Sciences'));
        }
    }

    public function test_stylesheets_use_only_defined_tokens(): void
    {
        $css = collect(['style', 'college-erp', 'erp-theme-tokens', 'erp-theme-layout', 'erp-theme-components', 'erp-theme-dashboard'])->map(fn ($name) => file_get_contents(public_path("assets/css/$name.css")))->implode("\n");
        preg_match_all('/var\((--(?:erp|brand)-[a-z0-9-]+)\)/', $css, $used);
        preg_match_all('/(--(?:erp|brand)-[a-z0-9-]+)\s*:/', $css, $defined);
        $this->assertSame([], array_values(array_diff(array_unique($used[1]), $defined[1])));
    }
}
