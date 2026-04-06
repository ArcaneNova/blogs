<?php

if (!function_exists('get_base_path')) {
    /**
     * Auto-detect application base path
     */
    function get_base_path()
    {
        // Check if base path is manually set in environment
        $envBasePath = env('APP_BASE_PATH');
        if ($envBasePath !== null && $envBasePath !== '') {
            return rtrim($envBasePath, '/');
        }
        
        // Check if base path was detected by index.php
        $detectedBasePath = $_ENV['APP_DETECTED_BASE_PATH'] ?? null;
        if ($detectedBasePath !== null) {
            return rtrim($detectedBasePath, '/');
        }
        
        // Auto-detect based on script path and request URI
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        
        // Extract the directory part from script name
        if (str_contains($scriptName, '/public/index.php')) {
            // Standard Laravel structure
            $basePath = str_replace('/public/index.php', '', $scriptName);
        } elseif (str_contains($scriptName, '/index.php')) {
            // Root index.php (like our setup)
            $basePath = str_replace('/index.php', '', $scriptName);
        } else {
            // Fallback: try to extract from request URI
            $pathParts = explode('/', trim($requestUri, '/'));
            if (count($pathParts) > 0 && !empty($pathParts[0])) {
                // Check if first part looks like a project folder
                if (!in_array($pathParts[0], ['admin', 'api', 'post', 'category', 'tag', 'search'])) {
                    $basePath = '/' . $pathParts[0];
                    // Check for second level (like freelancing-project/blogs)
                    if (count($pathParts) > 1 && !in_array($pathParts[1], ['admin', 'api', 'post', 'category', 'tag', 'search'])) {
                        $basePath .= '/' . $pathParts[1];
                    }
                } else {
                    $basePath = '';
                }
            } else {
                $basePath = '';
            }
        }
        
        return $basePath;
    }
}

if (!function_exists('blog_asset')) {
    /**
     * Generate asset URL that works both locally and on hosting
     */
    function blog_asset($path)
    {
        // Remove leading slash if present
        $path = ltrim($path, '/');
        
        // Get base path
        $basePath = get_base_path();
        
        return $basePath . '/' . $path;
    }
}

if (!function_exists('get_menu')) {
    /**
     * Get menu by slug with all active items
     */
    function get_menu($slug)
    {
        return \App\Models\Menu::where('slug', $slug)
            ->where('is_active', true)
            ->with(['items' => function($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }, 'items.children' => function($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->first();
    }
}

if (!function_exists('render_menu')) {
    /**
     * Render menu HTML
     */
    function render_menu($slug, $class = '', $itemClass = '')
    {
        $menu = get_menu($slug);
        
        if (!$menu || !$menu->items->count()) {
            return '';
        }
        
        $html = '<ul class="' . $class . '">';
        
        foreach ($menu->items as $item) {
            $html .= render_menu_item($item, $itemClass);
        }
        
        $html .= '</ul>';
        
        return $html;
    }
}

if (!function_exists('render_menu_item')) {
    /**
     * Render individual menu item
     */
    function render_menu_item($item, $itemClass = '', $level = 0)
    {
        $url = $item->url;
        $target = $item->target === '_blank' ? ' target="_blank"' : '';
        $icon = $item->icon ? '<i class="' . $item->icon . '"></i> ' : '';
        $hasChildren = $item->children->count() > 0;
        
        $html = '<li class="' . $itemClass . ($hasChildren ? ' has-children' : '') . '">';
        $html .= '<a href="' . $url . '"' . $target . '>' . $icon . $item->title . '</a>';
        
        if ($hasChildren) {
            $html .= '<ul class="sub-menu">';
            foreach ($item->children as $child) {
                $html .= render_menu_item($child, $itemClass, $level + 1);
            }
            $html .= '</ul>';
        }
        
        $html .= '</li>';
        
        return $html;
    }
}