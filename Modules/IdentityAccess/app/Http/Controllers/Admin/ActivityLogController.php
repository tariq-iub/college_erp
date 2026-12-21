<?php
namespace Modules\IdentityAccess\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
 public function index(Request $r){
  $logs=Activity::with('causer')->when($r->user_id,fn($q,$v)=>$q->where('causer_type',User::class)->where('causer_id',$v))
   ->when($r->event,fn($q,$v)=>$q->where('event',$v))
   ->when($r->subject_type,fn($q,$v)=>$q->where('subject_type',$v))
   ->when($r->date_from,fn($q,$v)=>$q->whereDate('created_at','>=',$v))
   ->when($r->date_to,fn($q,$v)=>$q->whereDate('created_at','<=',$v))
   ->when($r->ip,fn($q,$v)=>$q->where('properties->request->ip',$v))
   ->latest()->paginate((int) setting('rows_per_page', 15))->withQueryString();
  return view('admin.activity.index',['logs'=>$logs,'users'=>User::orderBy('name')->get()]);
 }
 public function show(Activity $activity){return view('admin.activity.show',compact('activity'));}
}
