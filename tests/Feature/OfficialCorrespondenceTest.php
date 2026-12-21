<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Modules\Correspondence\Mail\OfficialLetterMail;
use Modules\Correspondence\Models\OfficialLetter;
use Modules\DataLibrary\Models\Institution;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class OfficialCorrespondenceTest extends TestCase
{
    use RefreshDatabase;
    private function admin(): User {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create(); $user->roles()->attach($role); return $user;
    }
    private function payload(): array { return ['letter_date' => '2026-12-20', 'category' => 'official_letter', 'status' => 'draft', 'to_name' => 'Registrar', 'to_email' => 'registrar@example.org', 'from_name' => 'Principal', 'subject' => 'Official Notice', 'content' => '<p>Hello <strong>there</strong></p>']; }

    public function test_template_validation_and_preview_are_secured(): void {
        $this->seed(MenuSeeder::class); $this->actingAs($this->admin());
        $this->get(route('admin.settings.index', ['tab' => 'letter']))->assertOk()->assertSee('Letter Format')->assertSee('{{to}}');
        $data = ['letter_html_template' => '<p>{{to}} {{subject}} {{content}}</p>', 'letter_ref_prefix' => 'INST/CORR', 'letter_page_size' => 'A4', 'letter_margin_top' => 15, 'letter_margin_bottom' => 15, 'letter_margin_left' => 18, 'letter_margin_right' => 18];
        $this->from(route('admin.settings.index', ['tab' => 'letter']))->put(route('admin.settings.letter-format'), $data)->assertSessionHasErrors('letter_html_template');
        $data['letter_html_template'] = '<style>body { background: url(http://attacker/); }</style>{{to}} {{subject}} {{content}} {{from}}';
        $this->put(route('admin.settings.letter-format'), $data)->assertSessionHasErrors('letter_html_template');
        $data['letter_html_template'] = '{{to}} {{subject}} {{content}} {{from}} {{unknown-token}}';
        $this->put(route('admin.settings.letter-format'), $data)->assertSessionHasErrors('letter_html_template');
        $data['letter_html_template'] = '<style>p { color: red; }</style><p>{{to}} {{subject}} {{content}} {{from}}</p><script>alert(1)</script>';
        $this->put(route('admin.settings.letter-format'), $data)->assertRedirect();
        $this->put(route('admin.settings.letter-format.preview'), $data)->assertOk()->assertSee('Sample Official Correspondence')->assertDontSee('<script>', false)->assertHeader('Content-Security-Policy');
    }

    public function test_multiple_letters_preview_pdf_email_audit_and_private_attachments(): void {
        Storage::fake('local'); Mail::fake(); $this->seed(MenuSeeder::class); $this->actingAs($this->admin());
        $institution = Institution::create(['name' => 'Example College', 'code' => 'COL', 'is_active' => true]);
        Storage::fake('media');
        $institution->addMedia(UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80"><circle cx="40" cy="40" r="35" fill="#123456"/></svg>'), 'logo');
        $this->get(route('official-correspondence.create'))->assertOk()->assertSee('Next available');
        $data = $this->payload() + ['attachments' => [UploadedFile::fake()->create('evidence.pdf', 10, 'application/pdf')]];
        $this->post(route('official-correspondence.store'), $data)->assertRedirect();
        $this->post(route('official-correspondence.store'), $this->payload())->assertRedirect();
        $letters = OfficialLetter::orderBy('id')->get(); $first = $letters[0]; $second = $letters[1];
        $this->assertSame('INST/CORR/2026/0001', $first->reference_number); $this->assertSame('INST/CORR/2026/0002', $second->reference_number);
        $this->get(route('official-correspondence.index'))->assertOk()->assertSee('Official Notice');
        $this->get(route('official-correspondence.preview', $first))->assertOk()->assertSee('Email Dispatch History');
        $this->get(route('official-correspondence.edit', $first))->assertOk()->assertSee('evidence.pdf');
        $this->get(route('official-correspondence.send', $first))->assertOk()->assertSee('registrar@example.org');
        $this->get(route('official-correspondence.print', ['letter' => $first, 'embedded' => 1]))->assertOk()->assertSee('Example College')->assertSee('Official Notice')->assertSee('Hello')->assertSee('data:image/svg+xml;base64,', false);
        $pdf = $this->get(route('official-correspondence.pdf', $first))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame(1, preg_match_all('~/Type\s*/Page\b~', $pdf->streamedContent()));
        $attachment = $first->attachments()->firstOrFail();
        $this->get(route('official-correspondence.attachment', [$second, $attachment]))->assertNotFound();
        $this->post(route('official-correspondence.send.store', $first), ['to_email' => 'recipient@example.org', 'cc_emails' => 'copy@example.org', 'email_subject' => 'Letter', 'email_body' => 'Please see attached.', 'include_pdf' => 1, 'include_attachments' => 1])->assertRedirect();
        Mail::assertSent(OfficialLetterMail::class, function ($mail) {
            $mail->build();
            return str_starts_with($mail->pdfBytes ?? '', '%PDF-') && $mail->includeEnclosures && count($mail->rawAttachments) === 2;
        });
        $this->assertSame('sent', $first->fresh()->status); $this->assertDatabaseHas('official_letter_logs', ['official_letter_id' => $first->id, 'status' => 'sent']);
        $this->delete(route('official-correspondence.destroy', $first))->assertRedirect(); $this->assertSoftDeleted($first);
        $this->post(route('official-correspondence.restore', $first->id))->assertRedirect(); $this->assertNotSoftDeleted($first);
    }

    public function test_letter_content_is_sanitized_and_plain_fields_are_escaped(): void {
        $this->seed(MenuSeeder::class); $this->actingAs($this->admin());
        $data = $this->payload(); $data['to_name'] = '<img src=x onerror=alert(1)>'; $data['content'] = '<p>Safe</p><script>alert(1)</script>';
        $this->post(route('official-correspondence.store'), $data)->assertRedirect();
        $letter = OfficialLetter::firstOrFail();
        $this->assertStringNotContainsString('<script', $letter->content);
        $this->get(route('official-correspondence.print', ['letter' => $letter, 'embedded' => 1]))->assertOk()->assertSee('&lt;img', false)->assertDontSee('<script', false)->assertHeader('Content-Security-Policy');
    }

    public function test_custom_template_is_preserved_and_reset_uses_updated_default(): void {
        $this->seed(MenuSeeder::class); $this->actingAs($this->admin());
        $custom = '<div>{{to}} {{subject}} {{content}} {{from}}</div>';
        \Modules\Settings\Models\Setting::create(['group' => 'letter_format', 'key' => 'letter_html_template', 'value' => $custom]);
        $migration = require database_path('migrations/2026_12_21_000003_refresh_default_letterhead.php');
        $migration->up();
        $this->assertSame($custom, \Modules\Settings\Models\Setting::where('key', 'letter_html_template')->value('value'));
        $this->post(route('admin.settings.letter-format.reset'))->assertRedirect();
        $this->assertStringContainsString('Ref. No.: {{ref_no}}', \Modules\Settings\Models\Setting::where('key', 'letter_html_template')->value('value'));
    }

    public function test_staff_without_menu_access_cannot_use_correspondence(): void {
        $this->seed(MenuSeeder::class); $this->actingAs(User::factory()->create());
        $this->get(route('official-correspondence.index'))->assertForbidden();
        $this->post(route('official-correspondence.store'), $this->payload())->assertForbidden();
    }

    public function test_attached_letter_can_be_previewed_replaced_downloaded_and_emailed(): void {
        Storage::fake('local'); Mail::fake(); $this->seed(MenuSeeder::class); $this->actingAs($this->admin());
        $data = $this->payload(); unset($data['content']);
        $data['source_type'] = 'attached'; $data['attached_letter'] = UploadedFile::fake()->image('scan.png');
        $this->get(route('official-correspondence.attach'))->assertOk()->assertSee('Attached Letter');
        $this->post(route('official-correspondence.store'), $data)->assertRedirect();
        $letter = OfficialLetter::firstOrFail();
        $this->assertSame('attached', $letter->source_type); $this->assertNull($letter->content);
        $old = $letter->attachedLetter; Storage::disk('local')->assertExists($old->path);
        $this->get(route('official-correspondence.preview', $letter))->assertOk()->assertSee('data-fancybox', false);
        $this->get(route('official-correspondence.file', $letter))->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get(route('official-correspondence.pdf', $letter))->assertOk();
        $update = $this->payload(); unset($update['content']); $update['source_type'] = 'attached'; $update['attached_letter'] = UploadedFile::fake()->create('replacement.pdf', 10, 'application/pdf');
        $this->put(route('official-correspondence.update', $letter), $update)->assertRedirect();
        $letter->refresh(); $this->assertSame('application/pdf', $letter->attachedLetter->mime_type);
        Storage::disk('local')->assertMissing($old->path);
        $this->get(route('official-correspondence.preview', $letter))->assertOk()->assertSee('Attached Letter PDF');
        $this->post(route('official-correspondence.send.store', $letter), ['to_email' => 'recipient@example.org', 'email_subject' => 'Letter', 'email_body' => 'Attached letter.'])->assertRedirect();
        Mail::assertSent(OfficialLetterMail::class, function ($mail) { $mail->build(); return count($mail->rawAttachments) === 1 && $mail->pdfBytes === null; });
    }

    public function test_failed_dispatch_is_logged_without_exposing_secrets(): void {
        $this->seed(MenuSeeder::class); $this->actingAs($this->admin());
        $this->post(route('official-correspondence.store'), $this->payload())->assertRedirect();
        $letter = OfficialLetter::firstOrFail();
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('secret credentials'));
        $this->from(route('official-correspondence.send', $letter))->post(route('official-correspondence.send.store', $letter), ['to_email' => 'recipient@example.org', 'email_subject' => 'Letter', 'email_body' => 'Please see attached.'])->assertRedirect()->assertSessionHas('error');
        $this->assertSame('draft', $letter->fresh()->status);
        $log = $letter->logs()->firstOrFail(); $this->assertSame('failed', $log->status); $this->assertStringNotContainsString('secret credentials', $log->error_message);
    }
}
