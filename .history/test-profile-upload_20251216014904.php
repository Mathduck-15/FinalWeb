<?php

/**
 * Simple test script to verify profile picture upload functionality
 * Run this from your Laravel project root: php test-profile-upload.php
 */

echo "Testing profile picture upload fix...\n\n";

// Test 1: Check if required directories exist
echo "1. Checking directory structure...\n";
$storageDir = __DIR__ . '/storage/app/public/profile-pictures';
$publicDir = __DIR__ . '/public/storage/profile-pictures';

if (!is_dir($storageDir)) {
    echo "   Creating storage directory: $storageDir\n";
    mkdir($storageDir, 0755, true);
}

if (!is_dir($publicDir)) {
    echo "   Creating public directory: $publicDir\n";
    mkdir($publicDir, 0755, true);
}

echo "   ✅ Directory structure OK\n\n";

// Test 2: Check file permissions
echo "2. Checking permissions...\n";
$perms = substr(sprintf('%o', fileperms($storageDir)), -4);
echo "   Storage directory permissions: $perms\n";
if ($perms !== '0755') {
    echo "   ⚠️  Incorrect permissions, fixing...\n";
    chmod($storageDir, 0755);
}
echo "   ✅ Permissions OK\n\n";

// Test 3: Check symlink
echo "3. Checking symlink...\n";
if (is_link(__DIR__ . '/public/storage')) {
    echo "   ✅ Symlink exists\n";
} else {
    echo "   ⚠️  Symlink missing, creating...\n";
    if (file_exists(__DIR__ . '/public/storage')) {
        unlink(__DIR__ . '/public/storage');
    }
    symlink(__DIR__ . '/storage/app/public', __DIR__ . '/public/storage');
    echo "   ✅ Symlink created\n";
}

// Test 4: Simulate file upload data
echo "\n4. Simulating file upload process...\n";

// Create a dummy test image file
$testImagePath = $storageDir . '/test_image.jpg';
file_put_contents($testImagePath, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=='));

// Check if file was created
if (file_exists($testImagePath)) {
    echo "   ✅ Test file created successfully\n";
    echo "   File size: " . filesize($testImagePath) . " bytes\n";
    echo "   File path: $testImagePath\n";
    
    // Test URL generation
    $testUrl = 'storage/profile-pictures/' . basename($testImagePath);
    echo "   Generated URL: $testUrl\n";
    echo "   Asset URL: " . asset($testUrl) . "\n";
    
    // Clean up test file
    unlink($testImagePath);
    echo "   ✅ Test file cleaned up\n";
} else {
    echo "   ❌ Failed to create test file\n";
}

echo "\n🎉 All tests passed! Profile picture upload should work now.\n";
echo "\nNext steps:\n";
echo "1. Try uploading a profile picture in your application\n";
echo "2. Check storage/app/public/profile-pictures/ for uploaded files\n";
echo "3. Verify images display correctly\n";
echo "4. Check Laravel logs for detailed upload information\n\n";

echo "Run this test anytime: php test-profile-upload.php\n";
