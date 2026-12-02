<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\FinanceAccounting\Models\Bank;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class BankManagementTest extends TestCase
{
    use RefreshDatabase;
    private function userWithBanksAccess(): User {
        $this->seed(MenuSeeder::class);
        $role = Role::create(['name' => 'Bank Manager', 'slug' => 'bank-manager', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'banks')->firstOrFail());
        $user = User::factory()->create(); $user->roles()->attach($role); return $user;
    }
    private function data(): array { return ['bank_name' => 'National Bank', 'branch_code' => '001', 'address' => 'Main Road', 'account_title' => 'College', 'account_number' => '001234567', 'is_collection_account' => 1, 'is_active' => 1]; }
    public function test_bank_crud_search_and_restore(): void {
        $this->actingAs($this->userWithBanksAccess());
        $this->assertSame('finance', Menu::where('slug', 'banks')->firstOrFail()->parent->slug);
        $this->get(route('finance.banks.create'))->assertOk();
        $this->post(route('finance.banks.store'), $this->data())->assertRedirect(route('finance.banks.index'));
        $bank = Bank::firstOrFail();
        $this->assertSame('001234567', $bank->account_number);
        $this->get(route('finance.banks.index', ['search' => '001234567']))->assertOk()->assertSee('National Bank')->assertSee('bank-status-toggle');
        $this->get(route('finance.banks.show', $bank))->assertOk()->assertSee('001234567');
        $this->get(route('finance.banks.edit', $bank))->assertOk();
        $this->put(route('finance.banks.update', $bank), array_merge($this->data(), ['bank_name' => 'Updated Bank']))->assertRedirect();
        $this->delete(route('finance.banks.destroy', $bank))->assertRedirect(); $this->assertSoftDeleted($bank);
        $this->get(route('finance.banks.index'))->assertDontSee('Updated Bank');
        $this->get(route('finance.banks.index', ['show_deleted' => 1, 'search' => 'Updated']))->assertSee('Updated Bank')->assertSee('Restore Bank')->assertSee('show_deleted=1');
        $this->post(route('finance.banks.restore', $bank->id))->assertRedirect(); $this->assertNotSoftDeleted($bank);
    }
    public function test_validation_uniqueness_including_deleted_and_live_status(): void {
        $this->actingAs($this->userWithBanksAccess());
        $this->post(route('finance.banks.store'), [])->assertSessionHasErrors(['bank_name', 'branch_code', 'account_title', 'account_number', 'is_active', 'is_collection_account']);
        $bank = Bank::create($this->data());
        $this->post(route('finance.banks.store'), $this->data())->assertSessionHasErrors('account_number');
        $this->patchJson(route('finance.banks.status', $bank), ['is_active' => false])->assertOk()->assertJsonPath('is_active', false);
        $this->assertFalse($bank->fresh()->is_active);
        $this->patchJson(route('finance.banks.status', $bank), ['is_active' => 'invalid'])->assertUnprocessable();
        $bank->delete();
        $this->post(route('finance.banks.store'), $this->data())->assertSessionHasErrors('account_number');
        $this->patchJson(route('finance.banks.status', $bank->id), ['is_active' => true])->assertNotFound();
    }
    public function test_bank_routes_require_authentication_and_menu_access(): void {
        $this->seed(MenuSeeder::class); $bank = Bank::create($this->data());
        $this->get(route('finance.banks.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('finance.banks.index'))->assertForbidden();
        $this->patchJson(route('finance.banks.status', $bank), ['is_active' => false])->assertForbidden();
        $this->assertTrue($bank->fresh()->is_active);
    }
}
