<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Modules\DataLibrary\Models\Institution;
use Modules\IdentityAccess\Models\Role;
use Modules\Settings\Models\Setting;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create(); $user->roles()->attach($role); return $user;
    }

    public function test_settings_are_authorized_and_update_the_single_institution(): void
    {
        $this->seed(MenuSeeder::class);
        $this->get(route('admin.settings.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('admin.settings.index'))->assertForbidden();
        $this->actingAs($this->admin())->get(route('admin.settings.index'))->assertOk()->assertSee('Institution Profile');
        $this->put(route('admin.settings.institution'), ['name' => 'First College'])->assertRedirect();
        $institution = Institution::firstOrFail();
        $this->assertNull($institution->code);
        $this->put(route('admin.settings.institution'), ['name' => 'Updated College'])->assertRedirect();
        $this->assertDatabaseCount('institutions', 1);
        $this->assertSame('Updated College', $institution->fresh()->name);
        $this->get('/institutions')->assertNotFound();
    }

    public function test_email_and_display_settings_are_cached_safely_and_affect_mail(): void
    {
        Storage::fake('media'); $this->seed(MenuSeeder::class); $this->actingAs($this->admin());
        Institution::create(['code' => 'COL', 'name' => 'College', 'is_active' => true]);
        $mail = ['mail_mailer' => 'smtp', 'mail_host' => 'mail.example.org', 'mail_port' => 587, 'mail_encryption' => 'tls', 'mail_username' => 'user@example.org', 'mail_from_address' => 'office@example.org', 'mail_from_name' => 'Vision College'];
        $this->put(route('admin.settings.email'), $mail + ['mail_password' => 'secret-value'])->assertRedirect();
        $this->assertNotSame('secret-value', Setting::where('key', 'mail_password')->value('value'));
        $this->assertSame('secret-value', Crypt::decryptString(Setting::where('key', 'mail_password')->value('value')));
        $this->app->forgetInstance('mail.manager');
        $this->app->make('mail.manager');
        $this->assertSame('secret-value', config('mail.mailers.smtp.password'));
        $this->assertSame('mail.example.org', config('mail.mailers.smtp.host'));
        $this->assertSame('office@example.org', config('mail.from.address'));
        $this->put(route('admin.settings.email'), $mail + ['mail_password' => ''])->assertRedirect();
        $this->assertSame('secret-value', Crypt::decryptString(Setting::where('key', 'mail_password')->value('value')));
        $this->put(route('admin.settings.system'), ['currency_symbol' => 'Rs', 'currency_position' => 'right', 'date_format' => 'Y-m-d', 'time_format' => 'h:i A', 'rows_per_page' => 7, 'footer_text' => 'Custom Footer'])->assertRedirect();
        $this->assertSame('7', setting('rows_per_page'));
        $this->assertSame('1,234.00 Rs', format_currency(1234));
        $this->assertSame('2026-12-10', format_date('2026-12-10'));
        $this->get(route('admin.settings.index', ['tab' => 'email']))->assertOk()->assertSee('Vision College')->assertSee('Custom Footer');
    }

    public function test_historical_institutions_are_retained_when_updating_the_current_one(): void
    {
        $this->seed(MenuSeeder::class); $this->actingAs($this->admin());
        $current = Institution::create(['code' => 'CURRENT', 'name' => 'Current', 'is_active' => true]);
        $historical = Institution::create(['code' => 'OLD', 'name' => 'Historical', 'is_active' => false]);
        $this->put(route('admin.settings.institution'), ['code' => 'CURRENT', 'name' => 'Current College'])->assertRedirect();
        $this->assertSame('Current College', $current->fresh()->name);
        $this->assertSame('CURRENT', $current->fresh()->code);
        $this->assertSame('Historical', $historical->fresh()->name);
        $this->assertFalse($historical->fresh()->is_active);
    }

    public function test_institution_logo_replacement_removal_and_safe_svg(): void
    {
        Storage::fake('media'); $this->seed(MenuSeeder::class); $this->actingAs($this->admin());
        $this->put(route('admin.settings.institution'), ['name' => 'College', 'logo' => UploadedFile::fake()->image('first.png')])->assertRedirect();
        $institution = Institution::firstOrFail(); $old = $institution->getFirstMedia('logo');
        $this->assertNotNull($old); Storage::disk('media')->assertExists($old->file_name);
        $other = $institution->addMedia(UploadedFile::fake()->image('other.png'), 'other');
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80"><rect width="80" height="80" fill="#123456"/></svg>';
        $this->put(route('admin.settings.institution'), ['name' => 'College', 'logo' => UploadedFile::fake()->createWithContent('logo.svg', $svg)])->assertRedirect()->assertSessionHasNoErrors();
        $institution->refresh(); $logo = $institution->getFirstMedia('logo');
        $this->assertNotSame($old->id, $logo->id); $this->assertDatabaseHas('media', ['id' => $other->id, 'collection_name' => 'other']);
        Storage::disk('media')->assertMissing($old->file_name);
        $this->assertStringContainsString('data:image/svg+xml;base64,', app(\Modules\Settings\Services\SettingsService::class)->logoDataUri());
        $this->get(route('admin.settings.index'))->assertOk()->assertSee($logo->url);
        auth()->logout();
        $this->get(route('login'))->assertOk()->assertDontSee($logo->url)->assertSee('<span class="auth-lockup-name fw-normal">College</span>', false);
        $this->actingAs($this->admin());
        $unsafe = '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>';
        $this->put(route('admin.settings.institution'), ['name' => 'College', 'logo' => UploadedFile::fake()->createWithContent('bad.svg', $unsafe)])->assertSessionHasErrors('logo');
        $external = '<!DOCTYPE svg [<!ENTITY x SYSTEM "file:///etc/passwd">]><svg xmlns="http://www.w3.org/2000/svg"><text>&x;</text></svg>';
        $this->put(route('admin.settings.institution'), ['name' => 'College', 'logo' => UploadedFile::fake()->createWithContent('external.svg', $external)])->assertSessionHasErrors('logo');
        $this->assertSame($logo->id, $institution->fresh()->getFirstMedia('logo')->id);
        $this->put(route('admin.settings.institution'), ['name' => 'College', 'remove_logo' => 1])->assertRedirect();
        $this->assertNull($institution->fresh()->getFirstMedia('logo'));
        $this->assertDatabaseHas('media', ['id' => $other->id, 'collection_name' => 'other']);
    }
}
