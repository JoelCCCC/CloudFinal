<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage; // <-- Add this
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
// in app/Http/Controllers/ProfileController.php
public function update(ProfileUpdateRequest $request): RedirectResponse
{
    // Get the validated data, but exclude the photo for now.
    $validatedData = $request->except('profile_photo');

    // Fill the user model with validated text fields
    $request->user()->fill($validatedData);

    // If the email has changed, reset the verification status
    if ($request->user()->isDirty('email')) {
        $request->user()->email_verified_at = null;
    }

    // --- HANDLE THE PROFILE PICTURE UPLOAD ---
    if ($request->hasFile('profile_photo')) {
        // Delete the old photo if it exists
        if ($request->user()->profile_photo_path) {
            Storage::disk('public')->delete($request->user()->profile_photo_path);
        }
        // Store the new photo and get its path
        $path = $request->file('profile_photo')->store('profile-photos', 'public');
        // Save the path to the user model
        $request->user()->profile_photo_path = $path;
    }

    // Now save all changes (text fields and new photo path)
    $request->user()->save();

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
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

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
