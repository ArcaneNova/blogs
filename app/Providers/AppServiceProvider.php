<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Auto-detect and force URL generation for any folder structure
        $basePath = $this->detectBasePath();
        
        if ($basePath) {
            $protocol = request()->isSecure() ? 'https' : 'http';
            $host = request()->getHost();
            URL::forceRootUrl($protocol . '://' . $host . $basePath);
        }
    }
    
    /**
     * Detect application base path
     */
    private function detectBasePath()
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
        
        // Auto-detect based on script path
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        
        if (str_contains($scriptName, '/public/index.php')) {
            // Standard Laravel structure
            return str_replace('/public/index.php', '', $scriptName);
        } elseif (str_contains($scriptName, '/index.php')) {
            // Root index.php (like our setup)
            return str_replace('/index.php', '', $scriptName);
        }
        
        return '';
    }
}
