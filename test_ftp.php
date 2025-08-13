<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Storage;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing FTP connection...\n";

try {
    // Test if we can write to the server disk
    Storage::disk('server')->put('test.txt', 'Hello FTP!');
    echo "FTP connection successful! File uploaded.\n";
    
    // Test if we can read the file
    $content = Storage::disk('server')->get('test.txt');
    echo "File content: " . $content . "\n";
    
    // Clean up
    Storage::disk('server')->delete('test.txt');
    echo "Test file deleted.\n";
    
} catch (Exception $e) {
    echo "FTP Error: " . $e->getMessage() . "\n";
}

