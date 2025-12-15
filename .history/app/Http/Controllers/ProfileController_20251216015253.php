<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
        $validatedData = $request->validated();
        
        // Handle profile picture upload
        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            try {
                $validatedData = $this->handleProfilePictureUpload($request, $validatedData);
            } catch (\Exception $e) {
                Log::error('Profile picture upload failed', [
                    'user_id' => $request->user()->id,
                    'error' => $e->getMessage(),
                ]);
                return Redirect::back()
                    ->withErrors(['profile_picture' => 'Failed to upload profile picture: ' . $e->getMessage()])
                    ->withInput();
            }
        }

        // Handle remove profile picture checkbox
        if ($request->has('remove_profile_picture') && $request->boolean('remove_profile_picture')) {
            $user = $request->user();
            if ($user->profile_picture) {
                $this->deleteOldProfilePicture($user->profile_picture, $user->id);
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
     * Handle profile picture upload - simplified approach
     */
    private function handleProfilePictureUpload($request, $validatedData)
    {
        $user = $request->user();
        
        // Delete old profile picture if exists
        if ($user->profile_picture) {
            $this->deleteOldProfilePicture($user->profile_picture, $user->id);
        }
        
        $image = $request->file('profile_picture');
        
        if (!$image || !$image->isValid()) {
            throw new \Exception('Invalid or missing uploaded file');
        }

        // Generate unique filename
        $imageName = time() . '_' . $user->id . '.' . $image->getClientOriginalExtension();
        $imagePath = 'profile-pictures/' . $imageName;
        
        Log::info('Uploading profile picture', [
            'user_id' => $user->id,
            'filename' => $image->getClientOriginalName(),
            'target_path' => $imagePath,
        ]);
        
        // Use Laravel's simple putFileAs method
        $storedPath = Storage::disk('public')->putFileAs('profile-pictures', $image, $imageName);
        
        if (!$storedPath) {
            throw new \Exception('Failed to store file');
        }
        
        // Verify file was stored
        if (!Storage::disk('public')->exists($storedPath)) {
            throw new \Exception('File storage verification failed');
        }
        
        Log::info('Profile picture uploaded successfully', [
            'user_id' => $user->id,
            'stored_path' => $storedPath,
        ]);
        
        // Update the profile picture path in validated data
        $validatedData['profile_picture'] = $storedPath;
        
        return $validatedData;
    }

    /**
     * Delete old profile picture
     */
    private function deleteOldProfilePicture($oldPicture, $userId = null)
    {
        try {
            if (Storage::disk('public')->exists($oldPicture)) {
                Storage::disk('public')->delete($oldPicture);
                
                Log::info('Old profile picture deleted successfully', [
                    'user_id' => $userId,
                    'deleted_file' => $oldPicture,
                ]);
            } else {
                Log::warning('Old profile picture not found for deletion', [
                    'user_id' => $userId,
                    'missing_file' => $oldPicture,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to delete old profile picture', [
                'user_id' => $userId,
                'file' => $oldPicture,
                'error' => $e->getMessage(),
            ]);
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
