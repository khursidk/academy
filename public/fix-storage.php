<?php

/**
 * Laravel Storage Link Fixer for Shared Hosting
 * 
 * Usage:
 * 1. Upload this file to your 'public' or 'public_html' folder.
 * 2. Visit https://yourdomain.com/fix-storage.php in your browser.
 * 3. Delete this file after use for security.
 */

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

use Illuminate\Support\Facades\Artisan;

echo "<h3>Laravel Storage Link Fixer</h3>";

try {
    // 1. Try standard Artisan command
    $exitCode = Artisan::call('storage:link');
    echo "<p>Artisan storage:link output: " . Artisan::output() . "</p>";

    // 2. Manual link creation if artisan fails or for public_html
    $target = storage_path('app/public');
    $link = public_path('storage');

    if (file_exists($link)) {
        echo "<p style='color:orange'>Notice: 'public/storage' already exists. Attempting to recreate...</p>";
        if (is_link($link)) {
            unlink($link);
        } else {
             // If it's a directory, we might need to rename it
             rename($link, $link . '_backup_' . time());
        }
    }

    if (symlink($target, $link)) {
        echo "<p style='color:green'>Success: Symbolic link created successfully!</p>";
        echo "<ul>
                <li>Target: $target</li>
                <li>Link: $link</li>
              </ul>";
    } else {
        echo "<p style='color:red'>Error: Could not create symbolic link. Please check folder permissions.</p>";
    }

} catch (\Exception $e) {
    echo "<p style='color:red'>Exception: " . $e->getMessage() . "</p>";
}

echo "<hr><p><strong>IMPORTANT: Delete this file (fix-storage.php) from your server now!</strong></p>";
