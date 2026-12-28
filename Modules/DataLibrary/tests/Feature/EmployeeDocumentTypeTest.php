<?php

namespace Modules\DataLibrary\Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\DataLibrary\Contracts\EmployeeDocumentTypes;
use Modules\DataLibrary\Models\EmployeeDocumentType;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class EmployeeDocumentTypeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, MenuSeeder::class]);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('slug', 'administrator')->firstOrFail());
        $this->actingAs($user);
    }

    public function test_types_can_be_managed(): void
    {
        $this->get(route('employee-document-types.index'))->assertOk()->assertSee('CNIC Copy')->assertSee('Passport Photo');
        $this->get(route('employee-document-types.create'))->assertOk()->assertSee('Add Employee Document');
        $this->post(route('employee-document-types.store'), ['title' => 'CNIC Copy', 'is_active' => 1])->assertSessionHasErrors('title');
        $this->post(route('employee-document-types.store'), ['title' => 'Medical Certificate', 'is_active' => 1])->assertSessionHasNoErrors();
        $type = EmployeeDocumentType::where('title', 'Medical Certificate')->firstOrFail();
        $this->assertSame(7, $type->sort_order);
        $this->get(route('employee-document-types.edit', $type))->assertOk()->assertSee('Medical Certificate');
        $this->put(route('employee-document-types.update', $type), ['title' => 'Medical Fitness', 'is_active' => 0])->assertSessionHasNoErrors();
        $this->assertFalse(app(EmployeeDocumentTypes::class)->isActive($type->id));
        $this->delete(route('employee-document-types.destroy', $type))->assertRedirect();
        $this->assertSoftDeleted($type);
        $this->post(route('employee-document-types.restore', $type->id))->assertRedirect();
        $this->assertNotSoftDeleted($type);
    }

    public function test_order_is_saved_and_published(): void
    {
        $original = EmployeeDocumentType::orderBy('sort_order')->pluck('id')->all();
        $reversed = array_reverse($original);
        $url = route('employee-document-types.reorder');
        $this->postJson($url, ['page' => 1, 'ids' => $reversed, 'expected_ids' => $original])->assertOk();
        $this->assertSame($reversed, array_column(app(EmployeeDocumentTypes::class)->checklist(), 'id'));
        $this->postJson($url, ['page' => 1, 'ids' => $original, 'expected_ids' => $original])->assertUnprocessable();
        $this->postJson($url, ['page' => 1, 'ids' => array_slice($original, 1), 'expected_ids' => $reversed])->assertUnprocessable();
    }

    public function test_the_menu_sits_after_student_documents_without_moving_others(): void
    {
        $this->assertSame(
            ['designations' => 70, 'student-document-types' => 80, 'employee-document-types' => 85, 'expense-heads' => 90],
            Menu::where('slug', 'data-library')->firstOrFail()->children()->where('sort_order', '>=', 70)->pluck('sort_order', 'slug')->all(),
        );
    }
}
