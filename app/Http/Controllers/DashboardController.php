<?php

namespace App\Http\Controllers;

use App\Services\Dashboards\DashboardResolver;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $service = app(DashboardResolver::class)->resolve($request->user(), $request->routeIs('student.dashboard'));

        return view('dashboards.'.$service::VIEW, $service->build($request->user(), $request->only(['staff', 'students', 'calendar'])));
    }
}
