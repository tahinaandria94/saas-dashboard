<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('profilePhoto', [
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $previousPhotoPath = $user->profile_photo_path;
        $photoPath = $validated['profile_photo']->store('profile-photos/'.$user->getKey(), 'public');

        if ($photoPath === false) {
            return Redirect::route('profile.edit')
                ->withErrors(['profile_photo' => 'La photo n’a pas pu être enregistrée.'], 'profilePhoto');
        }

        $user->forceFill(['profile_photo_path' => $photoPath])->save();

        if ($previousPhotoPath !== null && ! Storage::disk('public')->delete($previousPhotoPath)) {
            logger()->warning('Unable to remove a replaced profile photo.', ['user_id' => $user->getKey()]);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-photo-updated');
    }

    public function deletePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();
        $photoPath = $user->profile_photo_path;

        $user->forceFill(['profile_photo_path' => null])->save();

        if ($photoPath !== null && ! Storage::disk('public')->delete($photoPath)) {
            logger()->warning('Unable to remove a deleted profile photo.', ['user_id' => $user->getKey()]);

            return Redirect::route('profile.edit')
                ->withErrors(['profile_photo' => 'La photo n’a pas pu être supprimée.'], 'profilePhoto');
        }

        return Redirect::route('profile.edit')->with('status', 'profile-photo-deleted');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        if ($user->profile_photo_path !== null && ! Storage::disk('public')->delete($user->profile_photo_path)) {
            logger()->warning('Unable to remove a deleted user profile photo.', ['user_id' => $user->getKey()]);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
