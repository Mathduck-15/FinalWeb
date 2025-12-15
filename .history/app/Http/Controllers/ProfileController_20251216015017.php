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
     * Handle profile picture upload
     */
    private function handleProfilePictureUpload($request, $validatedData)
    {
        $user = $request->user();
        
        // Delete old profile picture if exists
        if ($user->profile_picture) {
            $this->deleteOldProfilePicture($user->profile_picture, $user->id);
        }
        
        // Get the uploaded file
        $image = $request->file('profile_picture');
        
        if (!$image || !$image->isValid()) {
            throw new \Exception('Invalid or missing uploaded file');
        }

        // CAPTURE ALL FILE INFORMATION BEFORE ANY OPERATIONS
        $originalFilename = $image->getClientOriginalName();
        $originalSize = $image->getSize();
        $mimeType = $image->getMimeType();
        $clientExtension = $image->getClientOriginalExtension();
        $tempPath = $image->getPathname();

        // Log image information for debugging
        Log::info('Profile picture upload attempt', [
            'user_id' => $user->id,
            'filename' => $originalFilename,
            'filesize' => $originalSize,
            'mime_type' => $mimeType,
            'client_extension' => $clientExtension,
        ]);

        // Optional image information logging (no dimension restrictions)
        // Do this BEFORE move() to avoid file handle issues
        $imageDimensions = null;
        try {
            // Check if file exists and is readable before attempting getimagesize
            if (file_exists($tempPath) && is_readable($tempPath)) {
                $imageInfo = getimagesize($tempPath);
                if ($imageInfo !== false) {
                    $imageDimensions = [
                        'width' => $imageInfo[0],
                        'height' => $imageInfo[1],
                        'aspect_ratio' => round($imageInfo[0] / $imageInfo[1], 2),
                    ];

                    // Log dimensions for debugging (no restrictions)
                    Log::info('Image dimensions detected', [
                        'user_id' => $user->id,
                        'filename' => $originalFilename,
                        'width' => $imageDimensions['width'],
                        'height' => $imageDimensions['height'],
                        'aspect_ratio' => $imageDimensions['aspect_ratio'],
                    ]);
                } else {
                    Log::warning('Could not get image dimensions (file may be corrupted)', [
                        'user_id' => $user->id,
                        'filename' => $originalFilename,
                    ]);
                }
            } else {
                Log::warning('Image file not accessible for dimension check', [
                    'user_id' => $user->id,
                    'filename' => $originalFilename,
                    'path' => $tempPath,
                ]);
            }

        } catch (\Exception $e) {
            // Continue processing even if we can't get image info
            Log::warning('Image dimension check failed, proceeding with upload', [
                'user_id' => $user->id,
                'filename' => $originalFilename,
                'error' => $e->getMessage(),
            ]);
        }

        // Generate unique filename
        $imageName = time() . '_' . $user->id . '.' . $clientExtension;
        $imagePath = 'profile-pictures/' . $imageName;
        
        try {
            // Ensure directory exists
            $targetDirectory = storage_path('app/public/profile-pictures');
            if (!is_dir($targetDirectory)) {
                mkdir($targetDirectory, 0755, true);
            }
            



            // Use Storage::put() but with better error handling
            try {
                // Get the file contents while we still have access to the file object
                $fileContents = file_get_contents($tempPath);
                
                if ($fileContents === false) {
                    throw new \Exception('Failed to read uploaded file contents');
                }
                
                // Store using Laravel's Storage facade
                $stored = Storage::disk('public')->put($imagePath, $fileContents);
                
                if (!$stored) {
                    throw new \Exception('Storage::put() failed to store file');
                }
                
                // Verify the file was stored successfully
                $existsInStorage = Storage::disk('public')->exists($imagePath);
                if (!$existsInStorage) {
                    throw new \Exception('File does not exist in storage after put() operation');
                }
                
            } catch (\Exception $e) {
                Log::error('Storage::put() failed', [
                    'user_id' => $user->id,
                    'image_path' => $imagePath,
                    'temp_path' => $tempPath,
                    'error' => $e->getMessage(),
                ]);
                throw $e;
            }
            
            // Verify file is not empty using saved size info
            $storageFilePath = storage_path('app/public/' . $imagePath);
            if (!file_exists($storageFilePath)) {
                throw new \Exception('File not found in storage directory after put()');
            }
            
            if (filesize($storageFilePath) === 0 && $originalSize > 0) {
                Storage::disk('public')->delete($imagePath); // Clean up empty file
                throw new \Exception('Uploaded file is empty after storage');
            }
            

            // Log successful upload with verification details
            Log::info('Profile picture uploaded successfully', [
                'user_id' => $user->id,
                'image_name' => $imageName,
                'storage_path' => $imagePath,
                'full_path' => $storageFilePath,
                'file_exists' => file_exists($storageFilePath),
                'file_size' => filesize($storageFilePath),
                'original_size' => $originalSize,
                'dimensions' => $imageDimensions,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Profile picture upload failed', [
                'user_id' => $user->id,
                'image_name' => $imageName,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
        
        // Update the profile picture path in validated data
        $validatedData['profile_picture'] = $imagePath;
        
        return $validatedData;
    }




    /**
     * Delete old profile picture
     */
    private function deleteOldProfilePicture($oldPicture, $userId = null)
    {
        try {
            $fullPath = storage_path('app/public/' . $oldPicture);
            
            if (file_exists($fullPath)) {
                unlink($fullPath);
                
                Log::info('Old profile picture deleted successfully', [
                    'user_id' => $userId,
                    'deleted_file' => $oldPicture,
                    'full_path' => $fullPath,
                ]);
            } else {
                Log::warning('Old profile picture not found for deletion', [
                    'user_id' => $userId,
                    'missing_file' => $oldPicture,
                    'full_path' => $fullPath,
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
