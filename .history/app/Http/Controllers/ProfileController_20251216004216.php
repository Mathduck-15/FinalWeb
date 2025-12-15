<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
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
        $validatedData = $request->validated();
        
        // Handle profile picture upload with proper validation
        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            try {
                $validatedData = $this->handleProfilePictureUpload($request, $validatedData);
            } catch (\Exception $e) {
                return Redirect::back()
                    ->withErrors(['profile_picture' => 'Failed to upload profile picture: ' . $e->getMessage()])
                    ->withInput();
            }
        }
        
        // Handle remove profile picture checkbox
        if ($request->has('remove_profile_picture') && $request->boolean('remove_profile_picture')) {
            $user = $request->user();
            if ($user->profile_picture) {
                $this->deleteOldProfilePicture($user->profile_picture);
                $validatedData['profile_picture'] = null;
            }
        }
        
        // Update user with all validated data
        $request->user()->fill($validatedData);

        // Handle email verification if email changed
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }


    /**
     * Handle profile picture upload
     */
    private function handleProfilePictureUpload($request, $validatedData)
    {
        $user = $request->user();
        
        // Handle remove profile picture checkbox
        if ($request->has('remove_profile_picture') && $user->profile_picture) {
            $this->deleteOldProfilePicture($user->profile_picture);
            $validatedData['profile_picture'] = null;
            return $validatedData;
        }
        
        // Delete old profile picture if exists
        if ($user->profile_picture) {
            $this->deleteOldProfilePicture($user->profile_picture);
        }
        
        // Validate and store the new profile picture
        $request->validate([
            'profile_picture' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $image = $request->file('profile_picture');
        $imageName = time() . '_' . $user->id . '.' . $image->getClientOriginalExtension();
        
        // Create directory if it doesn't exist
        $directory = public_path('storage/profile-pictures');
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
        
        // Resize and store the image
        $image->move($directory, $imageName);
        
        // Update the profile picture path in validated data
        $validatedData['profile_picture'] = $imageName;
        
        return $validatedData;
    }

    /**
     * Delete old profile picture
     */
    private function deleteOldProfilePicture($oldPicture)
    {
        $oldPicturePath = public_path('storage/profile-pictures/' . $oldPicture);
        
        if (file_exists($oldPicturePath)) {
            unlink($oldPicturePath);
        }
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
