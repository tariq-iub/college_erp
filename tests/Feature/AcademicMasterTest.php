<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AcademicsMenuSeeder;
use Database\Seeders\ExampleFeeTemplateSeeder;
use Database\Seeders\ProgramLevelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\AffiliationPrograms\Models\CatalogProgram;
use Modules\AffiliationPrograms\Models\FeeHead;
use Modules\AffiliationPrograms\Models\FeeTemplate;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class AcademicMasterTest extends TestCase
{
    use RefreshDatabase;

    private function manager(array $slugs): void
    {
        $this->seed(AcademicsMenuSeeder::class);
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Academic manager', 'slug' => 'academic-manager', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', $slugs)->pluck('id'));
        $user->roles()->attach($role);
        $this->actingAs($user);
    }

    public function test_programs_are_protected_and_can_be_managed(): void
    {
        $this->manager(['academic-programs']);
        $this->get(route('academics.fee-heads.index'))->assertForbidden();
        $this->seed(ProgramLevelSeeder::class);
        $level = \Modules\AffiliationPrograms\Models\ProgramLevel::firstOrFail();
        $this->post(route('academics.programs.store'), ['title'=>'Computer Science','code'=>'CS','program_level_id'=>$level->id,'duration'=>4,'duration_unit'=>'year','is_active'=>1])->assertRedirect();
        $program = CatalogProgram::firstOrFail();
        $this->get(route('academics.programs.index'))
            ->assertOk()
            ->assertSee('Computer Science')
            ->assertSeeInOrder(['id="menu-search-modal"', route('academics.programs.index')], false)
            ->assertDontSee(route('academics.fee-heads.index'), false);
        $this->get(route('academics.programs.edit', $program))->assertOk();
        $this->put(route('academics.programs.update', $program), ['title'=>'Updated','code'=>'CS','program_level_id'=>$level->id,'duration'=>4,'duration_unit'=>'year','is_active'=>1])->assertRedirect();
        $this->assertDatabaseHas('programs', ['id'=>$program->id, 'title'=>'Updated']);
        $this->post(route('academics.programs.store'), ['title'=>'Duplicate','code'=>'CS','program_level_id'=>$level->id,'is_active'=>1])->assertSessionHasErrors('code');
        $this->delete(route('academics.programs.destroy', $program))->assertRedirect();
        $this->assertDatabaseMissing('programs', ['id'=>$program->id]);
    }

    public function test_levels_and_faculties_have_working_management_screens(): void
    {
        $this->manager(['academic-program-levels', 'academic-faculties']);
        foreach (['levels' => ['name' => 'Certificate', 'bootstrap_class' => 'badge bg-secondary'], 'faculties' => ['name' => 'Science']] as $kind => $data) {
            $this->get(route("academics.$kind.create"))->assertOk();
            $this->post(route("academics.$kind.store"), $data)->assertRedirect();
            $model = $kind === 'levels' ? \Modules\AffiliationPrograms\Models\ProgramLevel::firstOrFail() : \Modules\AffiliationPrograms\Models\Faculty::firstOrFail();
            $this->get(route("academics.$kind.index"))->assertOk()->assertSee($data['name']);
            $this->get(route("academics.$kind.edit", $model))->assertOk();
            $this->put(route("academics.$kind.update", $model), array_merge($data, ['name' => 'Updated']))->assertRedirect();
            $this->delete(route("academics.$kind.destroy", $model))->assertRedirect();
        }
    }
    public function test_fee_template_heads_support_validation_and_crud(): void
    {
        $this->manager(['academic-fee-heads', 'academic-fee-templates']);
        $this->post(route('academics.fee-heads.store'), ['title'=>'Tuition','is_active'=>1])->assertRedirect();
        $head = FeeHead::firstOrFail();
        $this->post(route('academics.fee-templates.store'), ['title'=>'Standard','is_active'=>1])->assertRedirect();
        $template = FeeTemplate::firstOrFail();
        $data = ['fee_head_id'=>$head->id,'amount'=>'5000.50','sort_order'=>1,'is_refundable'=>1,'is_optional'=>0];
        $this->post(route('academics.fee-templates.heads.store', $template), $data)->assertRedirect();
        $line = $template->heads()->firstOrFail();
        $this->get(route('academics.fee-templates.show', $template))->assertOk()->assertSee('Tuition');
        $this->post(route('academics.fee-templates.heads.store', $template), $data)->assertSessionHasErrors('fee_head_id');
        $this->put(route('academics.fee-templates.heads.update', [$template,$line]), array_merge($data,['amount'=>'-1']))->assertSessionHasErrors('amount');
        $this->put(route('academics.fee-templates.heads.update', [$template,$line]), array_merge($data,['amount'=>'6000.00']))->assertRedirect();
        $this->assertDatabaseHas('fee_template_heads', ['id'=>$line->id,'amount'=>'6000']);
        $this->delete(route('academics.fee-heads.destroy', $head))->assertSessionHas('error');
        $this->delete(route('academics.fee-templates.heads.destroy', [$template,$line]))->assertRedirect();
        $this->delete(route('academics.fee-templates.destroy', $template))->assertRedirect();
        $this->delete(route('academics.fee-heads.destroy', $head))->assertRedirect();
    }

    public function test_fee_template_directory_displays_the_sum_of_linked_fee_heads(): void
    {
        $this->manager(['academic-fee-templates']);
        $template = FeeTemplate::create(['title' => 'Standard Template']);
        FeeTemplate::create(['title' => 'Empty Template']);
        $tuition = FeeHead::create(['title' => 'Tuition']);
        $library = FeeHead::create(['title' => 'Library']);
        $template->heads()->create(['fee_head_id' => $tuition->id, 'amount' => '1100.25', 'is_refundable' => true]);
        $template->heads()->create(['fee_head_id' => $library->id, 'amount' => '234.42', 'is_optional' => true]);

        $this->get(route('academics.fee-templates.index'))
            ->assertOk()
            ->assertSeeTextInOrder(['Total Amount', 'Empty Template', '0.00', 'Standard Template', '1,334.67']);
    }

    public function test_menu_seeder_preserves_assignments_and_keeps_legacy_entries_outside_academics(): void
    {
        $legacy = Menu::create(['name'=>'Affiliation programs','slug'=>'affiliation-programs','route_name'=>'affiliation-programs.index','route_pattern'=>'affiliation-programs.*','is_active'=>true,'is_visible'=>true]);
        $role = Role::create(['name'=>'Existing role','slug'=>'existing-role','is_active'=>true]);
        $role->menus()->attach($legacy);
        $this->seed(AcademicsMenuSeeder::class);
        $this->seed(AcademicsMenuSeeder::class);
        $this->assertNull($legacy->fresh()->parent_id);
        $this->assertDatabaseHas('menu_role', ['menu_id'=>$legacy->id,'role_id'=>$role->id]);
        $this->assertSame(1, Menu::where('slug','academic-programs')->count());
    }
    public function test_example_seeder_is_idempotent(): void
    {
        $this->seed(ExampleFeeTemplateSeeder::class); $this->seed(ExampleFeeTemplateSeeder::class);
        $this->assertDatabaseCount('fee_heads', 6); $this->assertDatabaseCount('fee_template_heads', 6);
    }
}
