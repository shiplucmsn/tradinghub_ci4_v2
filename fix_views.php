<?php
$dir = new RecursiveDirectoryIterator('c:/laragon/www/tradinghub_v2/app/Views');
foreach (new RecursiveIteratorIterator($dir) as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        // Fix all variants of the broken $thisecho... view(
        $newContent = preg_replace('/\$this(echo)+\s+view\(/', 'echo view(', $content);
        if ($newContent !== $content) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Fixed: " . $file->getPathname() . "\n";
        }
    }
}
