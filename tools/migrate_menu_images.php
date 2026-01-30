<?php
// CLI migration script
// Usage: php tools/migrate_menu_images.php

$projectRoot = dirname(__DIR__);
$srcDir = $projectRoot . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR;
$dstDir = $srcDir . 'menu' . DIRECTORY_SEPARATOR;

if (!is_dir($srcDir)){
    echo "Source folder not found: $srcDir\n";
    exit(1);
}

if (!is_dir($dstDir)){
    if (!mkdir($dstDir, 0755, true)){
        echo "Failed to create destination folder: $dstDir\n";
        exit(1);
    }
}

$moved = 0;
$skipped = 0;
$errors = [];

$files = scandir($srcDir);
foreach ($files as $f) {
    if ($f === '.' || $f === '..') continue;
    // skip gallery folder and menu folder
    if ($f === 'gallery' || $f === 'menu') continue;
    $full = $srcDir . $f;
    if (!is_file($full)) continue;

    $dst = $dstDir . $f;
    if (file_exists($dst)){
        $skipped++;
        continue;
    }

    if (@rename($full, $dst)){
        $moved++;
    } else {
        $errors[] = "Failed to move $f";
    }
}

echo json_encode(["moved" => $moved, "skipped" => $skipped, "errors" => $errors], JSON_PRETTY_PRINT) . PHP_EOL;

?>
