<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Laravel project root
$laravelRoot = realpath(__DIR__ . '/..');

if (!$laravelRoot) {
    die('❌ Laravel root directory not found.');
}

// Change to Laravel root
chdir($laravelRoot);

// Composer
require $laravelRoot . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once $laravelRoot . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get filesystem paths
$publicStorage = $laravelRoot . '/public/storage';
$storageAppPublic = $laravelRoot . '/storage/app/public';

echo "<pre>";

echo "Laravel Root: " . $laravelRoot . PHP_EOL;
echo "Target: " . $publicStorage . PHP_EOL;
echo "Source: " . $storageAppPublic . PHP_EOL . PHP_EOL;

// Check source
if (!is_dir($storageAppPublic)) {
    die("❌ Source directory does not exist: {$storageAppPublic}");
}

// Remove incorrect existing link/directory
if (file_exists($publicStorage) || is_link($publicStorage)) {

    if (is_link($publicStorage)) {
        unlink($publicStorage);
        echo "Removed old symbolic link." . PHP_EOL;
    } elseif (is_dir($publicStorage)) {
        die(
            "❌ public/storage already exists as a REAL DIRECTORY.\n" .
            "Delete/rename it manually first: {$publicStorage}"
        );
    } else {
        unlink($publicStorage);
        echo "Removed old storage file." . PHP_EOL;
    }
}

// Create symbolic link manually
if (function_exists('symlink')) {

    if (@symlink($storageAppPublic, $publicStorage)) {

        echo "✅ Storage symbolic link created successfully!" . PHP_EOL;
        echo PHP_EOL;
        echo "Source: {$storageAppPublic}" . PHP_EOL;
        echo "Link:   {$publicStorage}" . PHP_EOL;

    } else {

        echo "❌ PHP symlink() failed." . PHP_EOL;
        echo "Your hosting provider may disable symbolic links." . PHP_EOL;
    }

} else {

    echo "❌ symlink() function is disabled/not available on this server." . PHP_EOL;
}

echo "</pre>";