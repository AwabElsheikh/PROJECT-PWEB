<?php
// Simple checker for uploaded images
// Usage: php tools/check_images.php

$projectRoot = dirname(__DIR__);
$base = $projectRoot . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR;

$folders = [
    'root' => $base,
    'menu' => $base . 'menu' . DIRECTORY_SEPARATOR,
    'gallery' => $base . 'gallery' . DIRECTORY_SEPARATOR,
];

$report = [];
foreach ($folders as $k => $dir){
    $report[$k] = ['exists' => is_dir($dir), 'files' => []];
    if (is_dir($dir)){
        $files = scandir($dir);
        foreach ($files as $f){
            if ($f === '.' || $f === '..') continue;
            $report[$k]['files'][] = $f;
        }
    }
}

echo json_encode($report, JSON_PRETTY_PRINT) . PHP_EOL;

?>
