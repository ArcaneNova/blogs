<?php

// Auto-detect base path and fix Laravel routing for any folder structure
function detectBasePath() {
    // Check if base path is manually set
    if (file_exists(__DIR__ . '/.env')) {
        $env = file_get_contents(__DIR__ . '/.env');
        if (preg_match('/APP_BASE_PATH=(.*)/', $env, $matches)) {
            $basePath = trim($matches[1], '"\'');
            if (!empty($basePath)) {
                return rtrim($basePath, '/');
            }
        }
    }
    
    // Auto-detect from script name
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    if (str_contains($scriptName, '/index.php')) {
        return str_replace('/index.php', '', $scriptName);
    }
    
    return '';
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = urldecode($uri);

// Get base path and remove it to get clean URI
$basePath = detectBasePath();
$cleanUri = $basePath ? str_replace($basePath, '', $uri) : $uri;

// Handle asset files (CSS, JS, images, etc.)
if (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$/', $cleanUri)) {
    $file = __DIR__ . '/public' . $cleanUri;
    if (file_exists($file)) {
        // Set proper content type headers
        $ext = strtolower(pathinfo($cleanUri, PATHINFO_EXTENSION));
        $contentTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript', 
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'svg' => 'image/svg+xml',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject'
        ];
        
        if (isset($contentTypes[$ext])) {
            header('Content-Type: ' . $contentTypes[$ext]);
            if (in_array($ext, ['css', 'js'])) {
                header('Cache-Control: public, max-age=31536000');
            }
        }
        
        readfile($file);
        exit;
    }
}

// Store the detected base path for Laravel to use
$_ENV['APP_DETECTED_BASE_PATH'] = $basePath;

// Set proper environment for Laravel
$_SERVER['REQUEST_URI'] = $cleanUri ?: '/';
$_SERVER['SCRIPT_NAME'] = '/public/index.php';

// Load Laravel application
require_once __DIR__.'/public/index.php';