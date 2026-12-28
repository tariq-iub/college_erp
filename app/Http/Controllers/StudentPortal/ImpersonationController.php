<?php

namespace App\Http\Controllers\StudentPortal;

use Lab404\Impersonate\Controllers\ImpersonateController;

class ImpersonationController extends ImpersonateController
{
    public function leave()
    {
        // The package otherwise gives a session override precedence over the Users directory.
        session()->forget('laravel-impersonate:leave_redirect_to');

        return parent::leave();
    }
}
