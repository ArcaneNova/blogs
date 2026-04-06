<?php

/**
 * Script to fix asset() calls to use blog_asset()
 */

function fixAssetCalls($directory) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory)
    );
    
    $fixed = 0;
    
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getPathname());
            $originalContent = $content;
            
            // Replace asset() calls for static assets only
            $patterns = [
                "/asset\('(images\/[^']+)'\)/" => "blog_asset('$1')",
                "/asset\('(css\/[^']+)'\)/" => "blog_asset('$1')",
                "/asset\('(js\/[^']+)'\)/" => "blog_asset('$1')",
                "/asset\('(plugins\/[^']+)'\)/" => "blog_asset('$1')",
                '/asset\("(images\/[^"]+)"\)/' => 'blog_asset("$1")',
                '/asset\("(css\/[^"]+)"\)/' => 'blog_asset("$1")',
                '/asset\("(js\/[^"]+)"\)/' => 'blog_asset("$1")',
                '/asset\("(plugins\/[^"]+)"\)/' => 'blog_asset("$1")',
            ];
            
            foreach ($patterns as $pattern => $replacement) {
                $content = preg_replace($pattern, $replacement, $content);
            }
            
            if ($content !== $originalContent) {
                file_put_contents($file->getPathname(), $content);
                echo "Fixed: " . $file->getPathname() . "\n";
                $fixed++;
            }
        }
    }
    
    echo "Total files fixed: $fixed\n";
}

// Fix all view files
fixAssetCalls(__DIR__ . '/resources/views');

echo "Asset fixing complete!\n";
?>