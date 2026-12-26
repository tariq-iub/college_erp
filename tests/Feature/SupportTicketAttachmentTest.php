<?php

namespace Tests\Feature;

use App\Models\SupportTicket;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Admissions\Models\Student;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class SupportTicketAttachmentTest extends TestCase
{
    use RefreshDatabase;

    private function studentUser(): array
    {
        $role = Role::firstOrCreate(['slug' => 'student'], ['name' => 'Student', 'is_active' => true]);
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach($role);
        $student = Student::create([
            'first_name' => 'Ayesha',
            'last_name' => 'Khan',
            'father_name' => 'Ahmed Khan',
            'cnic' => '35202-4587192-4',
            'dob' => '2004-04-12',
            'gender' => 'Female',
            'status' => 'active',
        ]);
        $student->user_id = $user->id;
        $student->save();

        return [$user, $student];
    }

    private function ticketPayload(array $overrides = []): array
    {
        return array_merge([
            'category' => 'Academics',
            'subject' => 'Transcript Request',
            'description' => 'I need an official transcript for my scholarship application.',
            'priority' => 'medium',
        ], $overrides);
    }

    public function test_create_form_includes_multipart_attachment_field_helper_text_and_client_validation(): void
    {
        [$user] = $this->studentUser();

        $response = $this->actingAs($user)->get(route('student.tickets.create'))->assertOk();

        $response->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('type="file"', false)
            ->assertSee('name="attachment"', false)
            ->assertSee('accept=".jpg,.jpeg,.png,.pdf"', false)
            ->assertSee('Attachment / Supporting Document (Optional)')
            ->assertSee('You can only upload an Image (JPG, JPEG, PNG) or PDF file. Maximum file size: 2 MB (files larger than 2 MB are not allowed).')
            ->assertSee('Only JPG, JPEG, PNG, and PDF files are allowed.')
            ->assertSee('File size must not exceed 2 MB.');
    }

    public function test_student_can_create_ticket_with_attachment_stored_through_has_media(): void
    {
        Storage::fake('media_private');
        [$user] = $this->studentUser();

        $response = $this->actingAs($user)->post(route('student.tickets.store'), $this->ticketPayload([
            'attachment' => UploadedFile::fake()->create('transcript.pdf', 500, 'application/pdf'),
        ]));

        $ticket = SupportTicket::firstOrFail();
        $response->assertRedirect(route('student.tickets.show', $ticket));

        $media = $ticket->getFirstMedia('attachments');
        $this->assertNotNull($media);
        $this->assertSame('attachments', $media->collection_name);
        Storage::disk('media_private')->assertExists($media->file_name);
        $this->assertDatabaseHas('media', [
            'model_type' => SupportTicket::class,
            'model_id' => $ticket->id,
            'collection_name' => 'attachments',
        ]);

        $this->get(route('student.tickets.show', $ticket))->assertOk()
            ->assertSee('Attachment / Supporting Document')
            ->assertSee('View Attachment')
            ->assertSee('Download Attachment')
            ->assertSee($media->url);
    }

    public function test_attachment_validation_rejects_invalid_type_and_oversized_file_with_friendly_messages(): void
    {
        Storage::fake('media_private');
        [$user] = $this->studentUser();

        $this->actingAs($user)->post(route('student.tickets.store'), $this->ticketPayload([
            'attachment' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ]))->assertSessionHasErrors(['attachment' => 'Only JPG, JPEG, PNG, and PDF files are allowed.']);

        $this->post(route('student.tickets.store'), $this->ticketPayload([
            'attachment' => UploadedFile::fake()->create('large.pdf', 2049, 'application/pdf'),
        ]))->assertSessionHasErrors(['attachment' => 'File size must not exceed 2 MB.']);

        $this->assertDatabaseCount('support_tickets', 0);
        $this->assertDatabaseCount('media', 0);
    }

    public function test_attachment_size_limit_is_strict_two_megabytes(): void
    {
        Storage::fake('media_private');
        [$user] = $this->studentUser();

        $this->actingAs($user)->post(route('student.tickets.store'), $this->ticketPayload([
            'attachment' => UploadedFile::fake()->create('exact.pdf', 2048, 'application/pdf'),
        ]))->assertRedirect();
        $this->assertDatabaseCount('support_tickets', 1);

        $this->post(route('student.tickets.store'), $this->ticketPayload([
            'attachment' => UploadedFile::fake()->create('over.pdf', 2049, 'application/pdf'),
        ]))->assertSessionHasErrors(['attachment' => 'File size must not exceed 2 MB.']);
        $this->assertDatabaseCount('support_tickets', 1);
    }

    public function test_student_ticket_listing_shows_attachment_column_and_preview_modal(): void
    {
        Storage::fake('media_private');
        [$user] = $this->studentUser();

        $this->actingAs($user)->post(route('student.tickets.store'), $this->ticketPayload([
            'subject' => 'With Attachment',
            'attachment' => UploadedFile::fake()->create('proof.pdf', 300, 'application/pdf'),
        ]))->assertRedirect();
        $this->post(route('student.tickets.store'), $this->ticketPayload([
            'subject' => 'Without Attachment',
        ]))->assertRedirect();

        $withAttachment = SupportTicket::where('subject', 'With Attachment')->firstOrFail();
        $media = $withAttachment->getFirstMedia('attachments');

        $this->get(route('student.tickets.index'))->assertOk()
            ->assertSee('>Attachment<', false)
            ->assertSee('View Attachment')
            ->assertSee('id="ticketAttachmentModal"', false)
            ->assertSee('id="ticketAttachmentModalImage"', false)
            ->assertSee('id="ticketAttachmentModalPdf"', false)
            ->assertSee('data-ticket-attachment-url="'.$media->url.'"', false)
            ->assertSee('data-ticket-attachment-type="pdf"', false)
            ->assertSee('Open in New Tab')
            ->assertSee('Download');
    }

    public function test_ticket_can_be_created_without_an_attachment(): void
    {
        Storage::fake('media_private');
        [$user] = $this->studentUser();

        $this->actingAs($user)->post(route('student.tickets.store'), $this->ticketPayload())->assertRedirect();

        $ticket = SupportTicket::firstOrFail();
        $this->assertNull($ticket->getFirstMedia('attachments'));
        $this->assertSame(0, $ticket->media()->count());
    }

    public function test_student_and_admin_ticket_pages_display_the_attachment(): void
    {
        Storage::fake('media_private');
        $this->seed(MenuSeeder::class);
        [$studentUser] = $this->studentUser();

        $this->actingAs($studentUser)->post(route('student.tickets.store'), $this->ticketPayload([
            'attachment' => UploadedFile::fake()->create('proof.pdf', 300, 'application/pdf'),
        ]))->assertRedirect();

        $ticket = SupportTicket::firstOrFail();
        $media = $ticket->getFirstMedia('attachments');
        $this->assertNotNull($media);

        $this->get(route('student.tickets.show', $ticket))->assertOk()
            ->assertSee($media->url)
            ->assertSee('View Attachment')
            ->assertSee('Download Attachment');

        $adminRole = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $admin = User::factory()->create(['is_active' => true]);
        $admin->roles()->attach($adminRole);

        $this->actingAs($admin)->get(route('admin.support-tickets.index'))->assertOk()
            ->assertSee('Transcript Request')
            ->assertSee('Ayesha Khan');
        $this->get(route('admin.support-tickets.show', $ticket))->assertOk()
            ->assertSee('Attachment / Supporting Document')
            ->assertSee($media->url)
            ->assertSee('View Attachment')
            ->assertSee('Download Attachment');

        $this->actingAs($studentUser)->get(route('admin.support-tickets.show', $ticket))->assertForbidden();
    }

    public function test_admin_can_reply_with_attachment_update_status_and_see_conversation(): void
    {
        Storage::fake('media_private');
        $this->seed(MenuSeeder::class);
        [$studentUser] = $this->studentUser();
        $adminRole = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $admin = User::factory()->create(['is_active' => true, 'name' => 'Registrar Office']);
        $admin->roles()->attach($adminRole);

        $this->actingAs($studentUser)->post(route('student.tickets.store'), $this->ticketPayload([
            'attachment' => UploadedFile::fake()->create('ticket-proof.pdf', 300, 'application/pdf'),
        ]))->assertRedirect();
        $ticket = SupportTicket::firstOrFail();

        $this->actingAs($studentUser)->post(route('student.tickets.reply', $ticket), [
            'message' => 'Student follow-up message.',
            'attachment' => UploadedFile::fake()->create('student-followup.png', 100, 'image/png'),
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.support-tickets.reply', $ticket), [
            'message' => 'We have received your request.',
            'status' => 'in_progress',
            'attachment' => UploadedFile::fake()->create('admin-response.pdf', 500, 'application/pdf'),
        ])->assertRedirect(route('admin.support-tickets.show', $ticket));
        $this->assertSame('in_progress', $ticket->fresh()->status);

        $replies = $ticket->replies()->with('media')->get();
        $this->assertCount(2, $replies);
        $this->assertSame('Student follow-up message.', $replies[0]->message);
        $this->assertNotNull($replies[0]->getFirstMedia('attachments'));
        $this->assertSame('We have received your request.', $replies[1]->message);
        $this->assertNotNull($replies[1]->getFirstMedia('attachments'));
        $this->assertDatabaseHas('media', [
            'model_type' => \App\Models\SupportTicketReply::class,
            'model_id' => $replies[1]->id,
            'collection_name' => 'attachments',
        ]);

        $studentShow = $this->actingAs($studentUser)->get(route('student.tickets.show', $ticket))->assertOk()
            ->assertSee('Student follow-up message.')
            ->assertSee('We have received your request.')
            ->assertSee('Admin / Staff')
            ->assertSee('Allowed formats: JPG, JPEG, PNG, PDF (Max size: 2 MB)')
            ->assertSee($replies[1]->getFirstMedia('attachments')->url);
        $studentShow->assertSee('modal-xl', false);

        $this->actingAs($admin)->get(route('admin.support-tickets.index'))->assertOk()
            ->assertSee('>Attachment<', false)
            ->assertSee('View Attachment')
            ->assertSee('modal-xl', false)
            ->assertSee($ticket->getFirstMedia('attachments')->url);

        $this->get(route('admin.support-tickets.show', $ticket))->assertOk()
            ->assertSee('Original Message')
            ->assertSee('Conversation')
            ->assertSee('Student follow-up message.')
            ->assertSee('We have received your request.')
            ->assertSee('Update Ticket Status')
            ->assertSee('Allowed formats: JPG, JPEG, PNG, PDF (Max size: 2 MB)')
            ->assertSee('data-ticket-attachment-url="'.$replies[1]->getFirstMedia('attachments')->url.'"', false);
    }

    public function test_admin_reply_attachment_validation_rejects_invalid_and_oversized_files(): void
    {
        Storage::fake('media_private');
        $this->seed(MenuSeeder::class);
        [$studentUser] = $this->studentUser();
        $adminRole = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $admin = User::factory()->create(['is_active' => true]);
        $admin->roles()->attach($adminRole);

        $this->actingAs($studentUser)->post(route('student.tickets.store'), $this->ticketPayload())->assertRedirect();
        $ticket = SupportTicket::firstOrFail();

        $this->actingAs($admin)->post(route('admin.support-tickets.reply', $ticket), [
            'message' => 'Bad file type.',
            'attachment' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors(['attachment' => 'Only JPG, JPEG, PNG, and PDF files are allowed.']);

        $this->post(route('admin.support-tickets.reply', $ticket), [
            'message' => 'Too large.',
            'attachment' => UploadedFile::fake()->create('large.pdf', 2049, 'application/pdf'),
        ])->assertSessionHasErrors(['attachment' => 'File size must not exceed 2 MB.']);

        $this->assertSame(0, $ticket->replies()->count());
    }
}
