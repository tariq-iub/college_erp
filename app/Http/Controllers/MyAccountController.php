<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Modules\IdentityAccess\Services\AuditService;
use Throwable;

class MyAccountController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->loadMissing(['media', 'roles']);
        return view('my-account.show', compact('user'));
    }

    public function updateProfile(Request $request, AuditService $audit): RedirectResponse
    {
        $data = $request->validateWithBag('profile', ['name' => ['required', 'string', 'max:255']]);
        $request->user()->update($data);
        $audit->log('account.profile.updated', 'Updated own account profile.', $request->user());
        return redirect()->route('my-account.show')->with('success', 'Account information updated successfully.');
    }

    public function updateAvatar(Request $request, AuditService $audit): RedirectResponse
    {
        $data = $request->validateWithBag('avatar', [
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $newMedia = null;
        try {
            $oldPath = DB::transaction(function () use ($request, $data, &$newMedia) {
                $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                $old = $user->media()->latest('id')->first();
                $newMedia = $user->addMedia($data['avatar']);
                if ($old) $old->delete();
                return $old?->file_name;
            });
        } catch (Throwable $exception) {
            if ($newMedia) Storage::disk('media')->delete($newMedia->file_name);
            throw $exception;
        }
        if ($oldPath) Storage::disk('media')->delete($oldPath);
        $audit->log('account.avatar.updated', 'Updated own profile picture.', $request->user());
        return redirect()->route('my-account.show')->with('success', 'Profile picture updated successfully.');
    }

    public function updatePassword(Request $request, AuditService $audit): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
        $request->user()->update(['password' => Hash::make($data['password'])]);
        $audit->log('account.password.updated', 'Updated own account password.', $request->user());
        return redirect()->route('my-account.show')->with('success', 'Password updated successfully.');
    }
}
