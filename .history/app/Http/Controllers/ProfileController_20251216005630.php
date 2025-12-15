<?php

namespace App\Http\Controllers;


use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
        
        // Delete old profile picture if exists
        if ($user->profile_picture) {
            $this->deleteOldProfilePicture($user->profile_picture);
        }
        
        // Get the uploaded file
        $image = $request->file('profile_picture');
        
        if (!$image || !$image->isValid()) {
            throw new \Exception('Invalid or missing uploaded file');
        }
        
        // Log image information for debugging
        \Log::info('Profile picture upload attempt', [
            'user_id' => $user->id,
            'filename' => $image->getClientOriginalName(),
            'filesize' => $image->getSize(),
            'mime_type' => $image->getMimeType(),
            'client_extension' => $image->getClientOriginalExtension(),
        ]);
        
        // Additional dimension validation with detailed error messages
        try {
            $imageInfo = getimagesize($image->getPathname());
            if ($imageInfo !== false) {
                $width = $imageInfo[0];
                $height = $imageInfo[1];
                
                // Log dimensions for debugging
                \Log::info('Image dimensions detected', [
                    'width' => $width,
                    'height' => $height,
                    'aspect_ratio' => round($width / $height, 2),
                ]);
                
                // Check minimum dimensions
                if ($width < 100 || $height < 100) {
                    throw new \Exception("Image dimensions are too small. Minimum required: 100×100 pixels. Your image: {$width}×{$height} pixels. Please upload a larger image.");
                }
                
                // Check maximum dimensions
                if ($width > 1024 || $height > 1024) {
                    throw new \Exception("Image dimensions are too large. Maximum allowed: 1024×1024 pixels. Your image: {$width}×{$height} pixels. Please resize your image or upload a smaller one.");
                }
                
            } else {
                \Log::warning('Failed to get image dimensions for profile picture', [
                    'user_id' => $user->id,
                    'filename' => $image->getClientOriginalName(),
                ]);
            }
        } catch (\Exception $e) {
            throw new \Exception('Image validation failed: ' . $e->getMessage());
        }
        
        // Generate unique filename
        $imageName = time() . '_' . $user->id . '.' . $image->getClientOriginalExtension();
        
        // Create directory if it doesn't exist
        $directory = public_path('storage/profile-pictures');
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
        
        // Store the image
        $imagePath = $directory . '/' . $imageName;
        $image->move($directory, $imageName);
        
        // Verify the file was actually moved
        if (!file_exists($imagePath)) {
            throw new \Exception('Failed to store uploaded file');
        }
        
        // Log successful upload
        \Log::info('Profile picture uploaded successfully', [
            'user_id' => $user->id,
            'image_name' => $imageName,
            'final_path' => $imagePath,
        ]);
        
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
