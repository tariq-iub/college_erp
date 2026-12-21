<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ExpenseHeadSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\DataLibrary\Models\ExpenseHead;
use Modules\FinanceAccounting\Models\LedgerAccount;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class ExpenseHeadTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): void
    {
        $this->seed(MenuSeeder::class);
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
    }

    public function test_seed_is_idempotent_and_provisions_expense_accounts(): void
    {
        $this->seed(ExpenseHeadSeeder::class);
        $this->seed(ExpenseHeadSeeder::class);
        $this->assertSame(34, ExpenseHead::count());
        $this->assertSame(34, LedgerAccount::where('code', 'like', 'EXP-%')->count());
        $head = ExpenseHead::where('name', 'Electricity Bills')->firstOrFail();
        $this->assertSame('expense', $head->ledgerAccount->type);
        $this->assertSame($head->code, $head->ledgerAccount->code);
        $this->assertSame($head->name, $head->ledgerAccount->name);
        $head->delete();
        $this->seed(ExpenseHeadSeeder::class);
        $this->assertSoftDeleted('expense_heads', ['id' => $head->id]);
        $this->assertSame(34, ExpenseHead::withTrashed()->count());
        $this->assertFalse($head->ledgerAccount->fresh()->is_active);
    }

    public function test_crud_synchronizes_account_and_preserves_its_identity_on_restore(): void
    {
        $this->admin();
        $this->assertSame('data-library', Menu::where('slug', 'expense-heads')->firstOrFail()->parent->slug);
        $data = ['code' => 'EXP-T01', 'name' => 'Special Equipment', 'category' => 'Academic', 'description' => 'Equipment for classes.', 'is_active' => '1'];
        $this->get(route('expense-heads.create'))->assertOk();
        $this->post(route('expense-heads.store'), $data)->assertSessionHasNoErrors()->assertRedirect(route('expense-heads.index'));
        $head = ExpenseHead::where('code', 'EXP-T01')->firstOrFail();
        $accountId = $head->ledger_account_id;
        $this->assertDatabaseHas('ledger_accounts', ['id' => $accountId, 'code' => 'EXP-T01', 'name' => 'Special Equipment', 'type' => 'expense', 'is_active' => true]);
        $this->get(route('expense-heads.show', $head))->assertOk()->assertSee('Special Equipment')->assertSee('EXP-T01');
        $this->get(route('expense-heads.edit', $head))->assertOk();
        $this->put(route('expense-heads.update', $head), array_replace($data, ['code' => 'EXP-T02', 'name' => 'Updated Equipment', 'is_active' => '0']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('ledger_accounts', ['id' => $accountId, 'code' => 'EXP-T02', 'name' => 'Updated Equipment', 'type' => 'expense', 'is_active' => false]);
        $this->delete(route('expense-heads.destroy', $head))->assertRedirect();
        $this->assertSoftDeleted('expense_heads', ['id' => $head->id]);
        $this->get(route('expense-heads.index', ['show_deleted' => 1, 'search' => 'EXP-T02']))->assertOk()->assertSee('Updated Equipment')->assertSee('Restore Expense Head')->assertSee('show_deleted=1');
        $this->post(route('expense-heads.restore', $head->id))->assertRedirect();
        $this->assertNotSoftDeleted('expense_heads', ['id' => $head->id]);
        $this->assertSame($accountId, $head->fresh()->ledger_account_id);
        $this->assertFalse($head->fresh()->ledgerAccount->is_active);
        $head->update(['is_active' => true]);
        $this->assertTrue($head->fresh()->ledgerAccount->is_active);
    }

    public function test_filters_uniqueness_and_authorization(): void
    {
        $this->seed(MenuSeeder::class);
        $this->get(route('expense-heads.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('expense-heads.index'))->assertForbidden();
        $this->admin();
        $first = ExpenseHead::create(['code' => 'EXP-A', 'name' => 'Electricity Cost', 'category' => 'Utilities', 'is_active' => true]);
        ExpenseHead::create(['code' => 'EXP-B', 'name' => 'Water Cost', 'category' => 'Utilities', 'is_active' => false]);
        LedgerAccount::create(['code' => 'TAKEN', 'name' => 'Existing Account', 'type' => 'income', 'is_system' => false, 'is_active' => true]);
        $this->get(route('expense-heads.index', ['search' => 'Electricity', 'category' => 'Utilities', 'status' => 'active']))->assertOk()->assertSee('Electricity Cost')->assertDontSee('Water Cost')->assertSee('Showing 1 to 1 of 1 Results');
        $this->post(route('expense-heads.store'), ['code' => 'TAKEN', 'name' => 'Other Cost', 'is_active' => 1])->assertSessionHasErrors('code');
        $this->post(route('expense-heads.store'), ['code' => 'EXP-NEW', 'name' => $first->name, 'is_active' => 1])->assertSessionHasErrors('name');
        $this->assertDatabaseMissing('ledger_accounts', ['code' => 'EXP-NEW']);
        try {
            ExpenseHead::create(['code' => 'EXP-ROLLBACK', 'name' => $first->name, 'is_active' => true]);
            $this->fail('Duplicate expense name was accepted.');
        } catch (\Illuminate\Database\QueryException $exception) {
            $this->assertDatabaseMissing('ledger_accounts', ['code' => 'EXP-ROLLBACK']);
        }
    }

    public function test_directory_paginating_and_explicit_menu_access(): void
    {
        $this->seed(MenuSeeder::class);
        $this->seed(ExpenseHeadSeeder::class);
        $role = Role::create(['name' => 'Library Manager', 'slug' => 'library-manager', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'expense-heads')->firstOrFail());
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user)->get(route('expense-heads.index', ['search' => 'EXP-', 'status' => 'active', 'page' => 2]))
            ->assertOk()->assertDontSee('34 Expense Heads')->assertSee('Showing 16 to 30 of 34 Results')->assertSee('status=active')->assertSee('search=EXP-');
        $this->get(route('expense-heads.create'))->assertOk();
    }
}
