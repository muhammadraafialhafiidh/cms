<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('app_setting')) {
    function app_setting($key, $default = null)
    {
        // Cache settings array indefinitely to avoid querying DB every time
        $settings = Cache::rememberForever('app_settings', function () {
            try {
                return Setting::pluck('value', 'key')->toArray();
            } catch (\Exception $e) {
                // Return empty array if table doesn't exist yet (e.g., during initial migration)
                return [];
            }
        });

        return $settings[$key] ?? $default;
    }
}
