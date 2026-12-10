<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\Account\UpdatePasswordRequest;
use App\Http\Requests\Account\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Profil & password akun sendiri (FR-ADM-026..027, FR-KAD-011..013).
 */
class ProfileController extends Controller
{
    public function __construct(private readonly ProfileService $profiles) {}

    public function edit(Request $request): View
    {
        return view('backend-testing.account.profile', ['user' => $request->user()->load('posyandu')]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $this->profiles->updateProfile(
            $request->user(),
            $request->validated(),
            $request->file('avatar'),
            $request->boolean('remove_avatar'),
        );

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $this->profiles->updatePassword($request->user(), (string) $request->validated('password'));

        return back()->with('status', 'Password berhasil diperbarui.');
    }
}
