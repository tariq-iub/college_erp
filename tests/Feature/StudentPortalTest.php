<?php
namespace Tests\Feature;

use App\Models\User;
use App\Models\SupportTicket;
use Database\Seeders\DemoSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Modules\Admissions\Models\Student;
use Modules\Academics\Models\Course;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Models\Menu;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;
    private function studentUser(Student $student): User {
        $user=User::factory()->create(['is_active'=>true]); $user->roles()->attach(Role::where('slug','student')->firstOrFail());
        $student->user_id=$user->id; $student->save(); return $user;
    }
    public function test_student_portal_scopes_finance_outlines_tickets_and_staff_routes(): void {
        $this->seed([RoleSeeder::class,MenuSeeder::class,RoleMenuSeeder::class,DemoSeeder::class]);
        $students=Student::orderBy('id')->take(2)->get(); $user=$this->studentUser($students[0]); $other=$this->studentUser($students[1]);
        $offerings=\Modules\Academics\Models\SessionProgram::orderBy('id')->take(2)->get();
        $first=ProgramEnrollment::create(['student_id'=>$students[0]->id,'session_program_id'=>$offerings[0]->id,'college_roll_number'=>'PORTAL-1','enrollment_date'=>now(),'status'=>'active']);
        $second=ProgramEnrollment::create(['student_id'=>$students[1]->id,'session_program_id'=>$offerings[1]->id,'college_roll_number'=>'PORTAL-2','enrollment_date'=>now(),'status'=>'active']);
        $own=$first->challans()->create(['challan_no'=>'P-OWN','issue_date'=>now(),'due_date'=>now(),'total_amount'=>100,'status'=>'unpaid']);
        $foreign=$second->challans()->create(['challan_no'=>'P-OTHER','issue_date'=>now(),'due_date'=>now(),'total_amount'=>200,'status'=>'unpaid']);
        $ticket=SupportTicket::create(['ticket_number'=>'TKT-20260001','student_id'=>$students[1]->id,'user_id'=>$other->id,'category'=>'Other','subject'=>'Private','description'=>'Private','priority'=>'low','status'=>'open']);
        Storage::fake('local'); Storage::disk('local')->put('outline.pdf','%PDF-1.4');
        $mapping=$offerings[1]->sessionProgramCourses()->create(['course_id'=>Course::firstOrFail()->id,'semester_number'=>1,'course_category'=>'core','is_mandatory'=>true,'sort_order'=>1,'outline_attachment'=>'outline.pdf','outline_attachment_original_name'=>'outline.pdf']);
        $this->actingAs($user)->get(route('student.dashboard'))->assertOk()->assertSee('PORTAL-1')->assertSee('P-OWN')->assertDontSee('P-OTHER');
        $this->get(route('student.challans.print',$own))->assertOk()->assertSee(route('student.challans.download',$own));
        $this->get(route('student.challans.download',$own))->assertOk()->assertHeader('content-type','application/pdf');
        $this->get(route('student.challans.index'))->assertOk()->assertSee('P-OWN')->assertDontSee('P-OTHER');
        $this->get(route('student.challans.print',$foreign))->assertForbidden();
        $this->get(route('student.challans.download',$foreign))->assertForbidden();
        $this->get(route('student.study-plan.outline',$mapping))->assertForbidden();
        $this->get(route('student.tickets.show',$ticket))->assertForbidden();
        $this->post(route('student.tickets.reply',$ticket),['message'=>'No'])->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('challans.print',$own))->assertForbidden();
        $this->get(route('student.ledger'))->assertOk(); $this->get(route('student.study-plan'))->assertOk(); $this->get(route('student.results'))->assertOk();
        $this->post(route('student.tickets.store'),['category'=>'Academics','subject'=>'Help','description'=>'Question','priority'=>'medium'])->assertRedirect();
        $this->assertDatabaseHas('support_tickets',['student_id'=>$students[0]->id,'user_id'=>$user->id,'subject'=>'Help']);
        $ownTicket=SupportTicket::where('subject','Help')->firstOrFail();
        $this->get(route('student.tickets.index'))->assertOk()->assertSee('Help')->assertDontSee('Private');
        $this->get(route('student.tickets.create'))->assertOk()->assertSee('Ticket Details');
        $this->get(route('student.tickets.show',$ownTicket))->assertOk()->assertSee('Question');
        $this->post(route('student.tickets.reply',$ownTicket),['message'=>'Follow up'])->assertRedirect();
        $this->get(route('student.tickets.show',$ownTicket))->assertOk()->assertSee('Follow up');
    }

    public function test_provisioning_and_impersonation_keep_students_out_of_staff_menus(): void {
        $this->seed([RoleSeeder::class,MenuSeeder::class,RoleMenuSeeder::class,DemoSeeder::class]);
        $student=Student::firstOrFail(); $student->email='portal.student@example.test'; $student->save();
        $admin=User::factory()->create(['is_active'=>true]); $admin->roles()->attach(Role::where('slug',config('rbac.super_admin_slug'))->firstOrFail());
        $this->actingAs($admin)->get(route('students.index',['search'=>$student->cnic]))->assertOk()->assertSeeInOrder(['Student Documents','Admission Tests','Create Login'])->assertSee('student-portal-login-'.$student->id);
        $this->get(route('students.show',$student))->assertOk()->assertDontSee('Create Portal Login');
        $this->actingAs($admin)->post(route('students.portal-login.store',$student),['password'=>'StudentPass123!','password_confirmation'=>'StudentPass123!'])->assertRedirect();
        $user=$student->fresh()->user; $this->assertNotNull($user); $this->assertTrue($user->hasRole('student'));
        $this->get(route('students.index',['search'=>$student->cnic]))->assertOk()->assertDontSee('Create Login');
        $this->get(route('impersonate',$user->id))->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))->assertOk()->assertViewIs('dashboards.student')->assertSee('Return to Parent')->assertDontSee('Student Directory')->assertDontSee('Expense Management');
        $this->get(route('impersonate.leave'))->assertRedirect(route('admin.users.index')); $this->assertAuthenticatedAs($admin);
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post(route('login.store'),['email'=>'portal.student@example.test','password'=>'StudentPass123!'])->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_student_menu_reseeding_moves_existing_items_without_losing_grants(): void {
        $this->seed([RoleSeeder::class,MenuSeeder::class,RoleMenuSeeder::class]);
        $role=Role::where('slug','student')->firstOrFail();
        $original=Menu::where('slug','student-portal-ledger')->firstOrFail();
        $id=$original->id;
        $this->seed(MenuSeeder::class);
        $this->seed(MenuSeeder::class);
        $apps=Menu::where('slug','student-portal-apps')->firstOrFail();
        $this->assertSame(['Classes','Certificates','Library','Account','Fee Ledger','Challans','Study Plan','Results','Support Tickets','News & Announcements','Classes','Payslips','Leaves'],$apps->children()->pluck('name')->all());
        $this->assertSame($id,$original->fresh()->id);
        $this->assertTrue($role->menus()->whereKey($id)->exists());
        $this->assertSame(1,Menu::where('slug','student-portal-ledger')->count());
        $this->assertNull(Menu::where('slug','student-portal-dashboard')->firstOrFail()->parent_id);
    }
}
