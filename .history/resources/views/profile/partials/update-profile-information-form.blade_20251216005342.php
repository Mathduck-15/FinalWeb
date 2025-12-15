<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Picture Section -->
        <div class="space-y-4">
            <div class="flex items-center space-x-6">
                <div class="shrink-0">
                    <img id="profile-picture-preview" class="h-24 w-24 rounded-full object-cover border-2 border-gray-300 dark:border-gray-600" 
                         src="{{ $user->profile_picture_url }}" 
                         alt="{{ $user->name }}" />
                </div>
                <div class="flex-1">
                    <label class="block">
                        <span class="sr-only">{{ __('Choose profile picture') }}</span>
                        <input type="file" 
                               id="profile_picture" 
                               name="profile_picture" 
                               accept="image/*"
                               class="block w-full text-sm text-gray-500 dark:text-gray-400
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-full file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100
                                      dark:file:bg-gray-700 dark:file:text-gray-300
                                      hover:file:cursor-pointer
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                                      dark:focus:ring-offset-gray-800" />
                    </label>
                    
                    <!-- Dimension Requirements Info -->
                    <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        <p class="font-medium">Image Requirements:</p>
                        <p>• Dimensions: 100×100 to 1024×1024 pixels</p>
                        <p>• Format: JPG, PNG, GIF (max 2MB)</p>
                        <p>• Recommended: 400×400 pixels for best quality</p>
                    </div>
                    
                    <!-- Image Info Display -->
                    <div id="image-info" class="mt-2 hidden">
                        <div class="text-xs text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-800 rounded px-2 py-1">
                            <span id="image-dimensions"></span> | 
                            <span id="image-size"></span> | 
                            <span id="image-format"></span>
                        </div>
                    </div>
                    
                    <!-- Validation Messages -->
                    <div id="validation-messages" class="mt-2 hidden">
                        <div id="validation-success" class="text-xs text-green-600 dark:text-green-400 hidden">
                            ✅ Image meets all requirements
                        </div>
                        <div id="validation-error" class="text-xs text-red-600 dark:text-red-400 hidden">
                            ❌ <span id="error-message"></span>
                        </div>
                    </div>
                    
                    <x-input-error class="mt-2" :messages="$errors->get('profile_picture')" />
                </div>
            </div>
        </div>

        <!-- Remove Profile Picture Option -->
        @if($user->profile_picture)
        <div class="flex items-center space-x-4">
            <label for="remove_profile_picture" class="flex items-center">
                <input type="checkbox" 
                       id="remove_profile_picture" 
                       name="remove_profile_picture" 
                       value="1"
                       class="rounded border-gray-300 dark:border-gray-600 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 dark:bg-gray-700 dark:text-blue-500" />
                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remove current profile picture') }}</span>
            </label>
        </div>
        @endif

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" autocomplete="tel" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="addressID" :value="__('Address ID')" />
            <x-text-input id="addressID" name="addressID" type="text" class="mt-1 block w-full" :value="old('addressID', $user->addressID)" autocomplete="street-address" />
            <x-input-error class="mt-2" :messages="$errors->get('addressID')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const profilePictureInput = document.getElementById('profile_picture');
            const profilePicturePreview = document.getElementById('profile-picture-preview');
            const removeProfilePicture = document.getElementById('remove_profile_picture');
            const imageInfo = document.getElementById('image-info');
            const validationMessages = document.getElementById('validation-messages');
            const validationSuccess = document.getElementById('validation-success');
            const validationError = document.getElementById('validation-error');
            const imageDimensions = document.getElementById('image-dimensions');
            const imageSize = document.getElementById('image-size');
            const imageFormat = document.getElementById('image-format');
            const errorMessage = document.getElementById('error-message');

            // Get the original image URL
            const originalImageUrl = "{{ $user->profile_picture_url }}";
            const defaultImageUrl = "{{ asset('images/default-avatar.png') }}";

            // Validation constants
            const MIN_WIDTH = 100;
            const MIN_HEIGHT = 100;
            const MAX_WIDTH = 1024;
            const MAX_HEIGHT = 1024;
            const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB

            // Format file size for display
            function formatFileSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + ' KB';
                return Math.round(bytes / (1024 * 1024) * 10) / 10 + ' MB';
            }

            // Format MIME type for display
            function formatMimeType(mimeType) {
                return mimeType.split('/')[1].toUpperCase();
            }

            // Basic validation function
            function validateBasic(file) {
                const errors = [];
                
                // Check file size
                if (file.size > MAX_FILE_SIZE) {
                    errors.push('File size must be less than 2MB');
                }
                
                // Check file format
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    errors.push('Format must be JPG, PNG, or GIF');
                }
                
                return {
                    isValid: errors.length === 0,
                    errors: errors,
                    size: file.size,
                    format: file.type
                };
            }

            // Enhanced validation with dimensions
            function validateImageWithDimensions(file) {
                return new Promise(function(resolve) {
                    const validation = validateBasic(file);
                    
                    // If basic validation fails, return early
                    if (!validation.isValid) {
                        resolve(validation);
                        return;
                    }
                    
                    // Create image to check dimensions
                    const img = new Image();
                    img.onload = function() {
                        const width = img.naturalWidth;
                        const height = img.naturalHeight;
                        
                        if (width < MIN_WIDTH || height < MIN_HEIGHT) {
                            validation.errors.push('Dimensions must be at least 100×100 pixels');
                        }
                        
                        if (width > MAX_WIDTH || height > MAX_HEIGHT) {
                            validation.errors.push('Dimensions must be no more than 1024×1024 pixels');
                        }
                        
                        validation.dimensions = { width: width, height: height };
                        validation.isValid = validation.errors.length === 0;
                        resolve(validation);
                    };
                    
                    img.onerror = function() {
                        validation.errors.push('Invalid image file');
                        validation.isValid = false;
                        validation.dimensions = { width: 0, height: 0 };
                        resolve(validation);
                    };
                    
                    img.src = URL.createObjectURL(file);
                });
            }

            // Handle profile picture change with validation
            if (profilePictureInput && profilePicturePreview) {
                profilePictureInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    
                    // Clear previous validation
                    imageInfo.classList.add('hidden');
                    validationMessages.classList.add('hidden');
                    validationSuccess.classList.add('hidden');
                    validationError.classList.add('hidden');
                    
                    if (!file) {
                        // Reset to original image if no file selected
                        profilePicturePreview.src = originalImageUrl;
                        return;
                    }
                    
                    // Enhanced validation
                    validateImageWithDimensions(file).then(function(validation) {
                        // Display image info
                        if (validation.dimensions) {
                            imageDimensions.textContent = validation.dimensions.width + '×' + validation.dimensions.height + 'px';
                        }
                        imageSize.textContent = formatFileSize(validation.size);
                        imageFormat.textContent = formatMimeType(validation.format);
                        imageInfo.classList.remove('hidden');
                        
                        if (validation.isValid) {
                            // Show success message
                            validationMessages.classList.remove('hidden');
                            validationSuccess.classList.remove('hidden');
                            validationError.classList.add('hidden');
                            
                            // Show preview
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                profilePicturePreview.src = e.target.result;
                            };
                            reader.readAsDataURL(file);
                            
                        } else {
                            // Show error message
                            validationMessages.classList.remove('hidden');
                            validationSuccess.classList.add('hidden');
                            validationError.classList.remove('hidden');
                            errorMessage.textContent = validation.errors.join(', ');
                            
                            // Reset input and preview
                            profilePictureInput.value = '';
                            profilePicturePreview.src = originalImageUrl;
                        }
                    });
                });
            }

            // Handle remove profile picture
            if (removeProfilePicture) {
                removeProfilePicture.addEventListener('change', function(e) {
                    if (e.target.checked) {
                        profilePicturePreview.src = defaultImageUrl;
                        profilePictureInput.value = '';
                        
                        // Clear validation messages
                        imageInfo.classList.add('hidden');
                        validationMessages.classList.add('hidden');
                    } else {
                        profilePicturePreview.src = originalImageUrl;
                    }
                });
            }
        });
    </script>
</section>
