<?php
// LEADSABI AI SNAPSHOT TOOL
// Run this file to generate a complete architecture map for AI context
header('Content-Type: text/plain');
$output = "LEADSABI PROJECT SNAPSHOT - " . date('Y-m-d H:i:s') . "\n";
$output .= "========================================\n\n";

$dir = new RecursiveDirectoryIterator(__DIR__);
$iterator = new RecursiveIteratorIterator($dir);
$filesList = [];

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getFilename() !== 'status.php' && $file->getFilename() !== 'project_snapshot.txt') {
        $path = str_replace(__DIR__ . DIRECTORY_SEPARATOR, '', $file->getPathname());
        $filesList[] = $path;
        $output .= "--- FILE: $path ---\n";
        $output .= file_get_contents($file->getPathname()) . "\n\n";
    }
}

$output .= "\n=== FOLDER STRUCTURE ===\n" . implode("\n", $filesList);

file_put_contents(__DIR__ . '/project_snapshot.txt', $output);
echo "✅ Snapshot successfully saved to project_snapshot.txt\n";
echo "You can now feed this file to any AI to understand the entire codebase.\n";