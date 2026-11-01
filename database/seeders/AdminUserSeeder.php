<?php
namespace Database\Seeders;
use Modules\IdentityAccess\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class AdminUserSeeder extends Seeder {
 public function run():void{
  if(!app()->environment(['local','testing'])) { $this->command?->warn('AdminUserSeeder skipped outside local/testing.'); return; }
  $password=env('INITIAL_ADMIN_PASSWORD');
  if(!$password){$this->command?->warn('INITIAL_ADMIN_PASSWORD is empty; development administrator not created.');return;}
  $user=User::updateOrCreate(['email'=>env('INITIAL_ADMIN_EMAIL','admin@example.test')],['name'=>env('INITIAL_ADMIN_NAME','Development Administrator'),'password'=>Hash::make($password),'is_active'=>true,'email_verified_at'=>now()]);
  if($role=Role::where('slug','super-admin')->first()) $user->roles()->syncWithoutDetaching([$role->id]);
 }}
