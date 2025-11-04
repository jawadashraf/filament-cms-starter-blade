<?php

use App\Models\Setting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

function c($dot, $default = null)
{
    return Arr::get(Setting::globals(), $dot) ?? $default;
}

function frontend_asset(?string $path, ?string $recipe = null): ?string
{
    if (blank($path)) {
        return null;
    }

    if (Str::startsWith($path, ['http://', 'https://'])) {
        return $path;
    }

    $recipes = [
        'BLOG_CARD' => [
            'resize' => [
                'width' => 600,
                'height' => 400,
                'fit' => 'cover',
            ],
        ],
        'BLOG' => [
            'resize' => [
                'width' => 850,
                'fit' => 'contain',
            ],
        ],
        'PERSON_SMALL' => [
            'resize' => [
                'width' => 100,
                'height' => 100,
                'fit' => 'cover',
            ],
        ],
        'DETAIL_SECTION' => [
            'resize' => [
                'width' => 1700,
                'height' => 1134,
                'fit' => 'cover',
            ],
        ],
    ];

    $cdnUrl = env('VITE_CDN_URL');

    if (empty($cdnUrl)) {
        return Storage::url($path);
    }

    if (Str::contains($path, 'svg')) {
        $bucket = env('VITE_AWS_BUCKET');
        $region = env('VITE_AWS_DEFAULT_REGION');
        $root = trim(env('VITE_AWS_BUCKET_ROOT'), '/');
        $key = $root ? "{$root}/".ltrim($path, '/') : ltrim($path, '/');

        return "https://{$bucket}.s3.{$region}.amazonaws.com/{$key}";
    }

    $root = trim(env('VITE_AWS_BUCKET_ROOT'), '/');
    $key = $root ? "{$root}/".ltrim($path, '/') : ltrim($path, '/');

    $properties = [
        'key' => $key,
        'edits' => $recipe && isset($recipes[$recipe]) ? $recipes[$recipe] : null,
    ];

    return $cdnUrl . base64_encode(json_encode($properties));
}
