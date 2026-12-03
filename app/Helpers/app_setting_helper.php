<?php

if (! function_exists('app_setting')) {
    function app_setting($key, $default = '')
    {
        static $settings = null;

        // Default bawaan kalau data di database kosong
        $defaults = [
            'store_name'        => 'Nama Toko',
            'store_logo'        => '',
            'store_favicon'     => '',
            'store_description' => 'Sistem Kasir Pintar',
            'footer_text'       => 'Powered by Kelompok 6',
        ];

        // Query hanya sekali per request, lalu disimpan di variabel static
        if ($settings === null) {
            try {
                $settings = (new \App\Models\SettingModel())->getAllSettings();
            } catch (\Throwable $e) {
                $settings = [];
            }
        }

        $value = $settings[$key] ?? null;

        if ($value === null || $value === '') {
            return $defaults[$key] ?? $default;
        }

        return $value;
    }
}