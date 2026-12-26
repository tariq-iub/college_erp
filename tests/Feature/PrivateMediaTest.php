<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\SupportTicket;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Admissions\Models\Student;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class PrivateMediaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('media');
        Storage::fake('media_private');
    }

    private function student(string $cnic): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::firstOrCreate(['slug' => 'student'], ['name' => 'Student', 'is_active' => true]));
        $student = Student::create(['first_name' => 'Test', 'last_name' => 'Student', 'father_name' => 'Parent', 'cnic' => $cnic, 'dob' => '2004-01-01', 'gender' => 'Other', 'status' => 'active']);
        $student->forceFill(['user_id' => $user->id])->save();

        return $user;
    }

    private function ticket(User $user, string $number = 'TKT-20260001'): SupportTicket
    {
        return SupportTicket::create(['ticket_number' => $number, 'student_id' => $user->student->id, 'user_id' => $user->id, 'category' => 'Other', 'subject' => 'Help', 'description' => 'Help', 'priority' => 'low', 'status' => 'open']);
    }

    public function test_ticket_and_reply_attachments_are_limited_to_the_owner_and_support_staff(): void
    {
        $this->seed(MenuSeeder::class);
        $owner = $this->student('35202-0000001-1');
        $other = $this->student('35202-0000002-1');
        $staff = User::factory()->create();
        $role = Role::create(['name' => 'Support', 'slug' => 'support', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'support-tickets')->firstOrFail());
        $staff->roles()->attach($role);
        $ticket = $this->ticket($owner);
        $files = [
            $ticket->addMedia(UploadedFile::fake()->image('ticket.jpg')),
            $ticket->replies()->create(['user_id' => $staff->id, 'message' => 'Reply'])->addMedia(UploadedFile::fake()->image('reply.jpg')),
        ];
        $avatar = $owner->addMedia(UploadedFile::fake()->image('avatar.jpg'));

        foreach ($files as $file) {
            $student = route('student.tickets.attachment', $file);
            $admin = route('admin.support-tickets.attachment', $file);
            $this->actingAs($owner)->get(route('student.tickets.show', $ticket))->assertOk()->assertSee($student, false)->assertDontSee($admin, false);
            $this->get($student)->assertOk();
            $this->get($admin)->assertForbidden();
            $this->actingAs($other)->get($student)->assertForbidden();
            $this->actingAs($staff)->get(route('admin.support-tickets.show', $ticket))->assertOk()->assertSee($admin, false);
            $this->get($admin)->assertOk();
            $this->actingAs(User::factory()->create())->get($admin)->assertForbidden();
        }
        $this->actingAs($staff)->get(route('admin.support-tickets.attachment', $avatar))->assertNotFound();
        $this->actingAs($owner)->get(route('student.tickets.attachment', $avatar))->assertNotFound();
    }

    public function test_existing_public_files_are_moved_safely_and_only_once(): void
    {
        $owner = $this->student('35202-0000001-1');
        $avatar = $owner->addMedia(UploadedFile::fake()->image('avatar.jpg'));
        $old = fn (SupportTicket $ticket, string $file) => Media::findOrFail(DB::table('media')->insertGetId(['model_type' => SupportTicket::class, 'model_id' => $ticket->id, 'collection_name' => 'attachments', 'file_name' => $file, 'file_path' => "/storage/media/$file", 'size' => 7]));
        $media = $old($this->ticket($owner), 'old.pdf');
        Storage::disk('media')->put('old.pdf', 'content');

        // Before the move, the file is still served through the authorized route.
        $this->actingAs($owner)->get(route('student.tickets.attachment', $media))->assertOk();

        $this->artisan('media:secure', ['--dry-run' => true])->expectsOutputToContain('Files to move: 1')->assertSuccessful();
        Storage::disk('media')->assertExists('old.pdf');

        $this->artisan('media:secure')->expectsOutputToContain('Files moved: 1')->assertSuccessful();
        Storage::disk('media')->assertMissing('old.pdf');
        $this->assertSame('content', Storage::disk('media_private')->get('old.pdf'));
        $this->assertSame('media_private', $media->fresh()->disk);
        Storage::disk('media')->assertExists($avatar->file_name);
        $this->get(route('student.tickets.attachment', $media))->assertOk();
        $this->artisan('media:secure')->expectsOutputToContain('Files moved: 0')->assertSuccessful();

        // A conflicting private copy must never cost the original.
        $conflict = $old($this->ticket($owner, 'TKT-20260002'), 'conflict.pdf');
        Storage::disk('media')->put('conflict.pdf', 'original');
        Storage::disk('media_private')->put('conflict.pdf', 'different');
        $this->artisan('media:secure')->expectsOutputToContain('Problems: 1')->assertFailed();
        $this->assertSame('original', Storage::disk('media')->get('conflict.pdf'));
        $this->assertSame('media', $conflict->fresh()->disk);
    }
}
