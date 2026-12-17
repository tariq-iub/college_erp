<?php
namespace App\Http\Controllers\StudentPortal;

use Illuminate\Http\Request;

class ImpersonationController extends \Lab404\Impersonate\Controllers\ImpersonateController
{
    public function take(Request $request, $id, $guardName = null)
    {
        $response = parent::take($request, $id, $guardName);
        if (app('impersonate')->isImpersonating() && auth()->user()?->hasRole('student')) {
            return redirect()->route('student.dashboard');
        }
        return $response;
    }
}
