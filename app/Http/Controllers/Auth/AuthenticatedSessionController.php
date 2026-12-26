<?php

namespace App\Http\Controllers\Auth;

use App\Contracts\HomePage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'The provided credentials are invalid.']);
        }
        $request->session()->regenerate();
        if (! $request->user()->is_active || $request->user()->trashed()) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'This account is inactive.']);
        }

        if ($request->user()->hasRole('student')) {
            $request->session()->forget('url.intended');
            return redirect()->route('student.dashboard');
        }
        // Users without the dashboard, such as teachers, start at the first page in their menu.
        if (! $request->user()->canAccessRoute('dashboard') && ($home = app(HomePage::class)->homeUrl($request->user()))) {
            if ($request->session()->get('url.intended') === route('dashboard')) $request->session()->forget('url.intended');
            return redirect()->intended($home);
        }
        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
