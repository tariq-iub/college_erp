<?php
namespace App\Http\Controllers;

use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use App\Models\User;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
 public function __invoke(){
  return view('dashboard',[
   'stats'=>[
    'users'=>User::count(),
    'active_users'=>User::where('is_active',true)->count(),
    'roles'=>Role::count(),
    'menus'=>Menu::count(),
    'unauthorized'=>Activity::where('event','unauthorized_access_attempt')->where('created_at','>=',now()->subDay())->count(),
   ],
   'activities'=>Activity::latest()->limit(8)->get(),
  ]);
 }
}
