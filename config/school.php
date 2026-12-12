<?php

return [

    'identity' => [
        'name' => 'SMK Negeri 1 Bantul',
        'logo' => 'images/logo.png',
    ],

    'contact' => [
        'phone' => '+62 851-2260-3820',
        'email' => 'info@smkn1bantul.sch.id',
        'address' => 'Jl. Parangtritis No.KM.11, Dukuh, Sabdodadi, Kec. Bantul, Kab. Bantul Daerah Istimewa Yogyakarta 55715',
        'map_url' => 'https://maps.app.goo.gl/oSFhstRdtoYyttwA7',
        'map_embed' => 'https://maps.google.com/maps?q=SMK%20Negeri%201%20Bantul&t=&z=16&ie=UTF8&iwloc=&output=embed',
        'whatsapp' => '6285122603820',
    ],

    'socials' => [
        ['name' => 'YouTube', 'handle' => '@officialsmkn1bantul', 'url' => 'https://www.youtube.com/@officialsmkn1bantul', 'icon' => 'youtube'],
        ['name' => 'Instagram', 'handle' => '@smkn1bantul', 'url' => 'https://www.instagram.com/smkn1bantul', 'icon' => 'instagram'],
        ['name' => 'Twitter / X', 'handle' => '@skansaba_id', 'url' => 'https://twitter.com/skansaba_id', 'icon' => 'twitter'],
        ['name' => 'TikTok', 'handle' => '@skansaba.id', 'url' => 'https://www.tiktok.com/@skansaba.id', 'icon' => 'tiktok'],
    ],

    'hero' => [
        'video' => 'video/hero.mp4',
        'fallback' => 'images/hero-fallback.svg',
    ],

    'seo' => [
        'description' => 'Tur virtual 360° SMK Negeri 1 Bantul. Jelajahi 60 ruangan di 2 lantai sekolah langsung dari browser, tanpa aplikasi.',
        'google_verification' => env('GOOGLE_SITE_VERIFICATION'),
        'bing_verification' => env('BING_SITE_VERIFICATION'),
    ],

];
