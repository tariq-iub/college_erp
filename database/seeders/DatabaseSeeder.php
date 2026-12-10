<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run():void{$this->call(
    [
        RoleSeeder::class,
        MenuSeeder::class,
        RoleMenuSeeder::class,
        ProgramLevelSeeder::class,
        MisCitiesSeeder::class,
        AdminUserSeeder::class,
        ReligionSeeder::class,
        \Modules\FinanceAccounting\Database\Seeders\LedgerAccountSeeder::class,
        ExpenseHeadSeeder::class,
    ]);
}
}
