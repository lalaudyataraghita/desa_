<?php
$dir = new RecursiveDirectoryIterator(__DIR__ . '/resources/views');
$files = new RecursiveIteratorIterator($dir);

foreach ($files as $file) {
    if ($file->getExtension() === 'php') {
        $path = $file->getPathname();
        $content = file_get_contents($path);
        
        $original = $content;

        // Replace `<form ... class="abc" onsubmit="return confirm('xyz')">` with `class="abc swal-form" data-text="xyz"`
        $content = preg_replace('/class="([^"]+)"\s*onsubmit="return confirm\(\'([^\']+)\'\)"/', 'class="$1 swal-form" data-text="$2"', $content);
        
        // Replace `<form ... onsubmit="return confirm('xyz')">` with `class="swal-form" data-text="xyz"`
        $content = preg_replace('/onsubmit="return confirm\(\'([^\']+)\'\)"/', 'class="swal-form" data-text="$1"', $content);
        
        // Replace `<a ... class="abc" onclick="return confirm('xyz')">` with `class="abc swal-btn" data-text="xyz"`
        $content = preg_replace('/class="([^"]+)"\s*onclick="return confirm\(\'([^\']+)\'\)"/', 'class="$1 swal-btn" data-text="$2"', $content);

        // Just in case it's on a new line
        $content = preg_replace('/class="([^"]+)"\r?\n\s*onsubmit="return confirm\(\'([^\']+)\'\)"/', 'class="$1 swal-form" data-text="$2"', $content);

        if ($original !== $content) {
            file_put_contents($path, $content);
            echo "Updated: $path\n";
        }
    }
}
echo "Done.\n";
