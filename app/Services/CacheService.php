<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class CacheService
{
    public static function bustProducts(): void
    {
        Cache::forget('products.featured');
        Cache::forget('products.all');
    }

    public static function bustCategories(): void
    {
        Cache::forget('categories.active');
    }

    public static function bustSettings(): void
    {
        Cache::forget('settings.public');
    }

    public static function getFeaturedProducts()
    {
        return Cache::remember('products.featured', 600, function () {
            return \App\Models\Product::with(['category:id,name,slug', 'images'])
                ->featured()
                ->latest()
                ->take(8)
                ->get();
        });
    }

    public static function getCategories()
    {
        return Cache::remember('categories.active', 600, function () {
            return Category::active()
                ->withCount('products')
                ->orderBy('sort_order')
                ->get();
        });
    }

    public static function getSettings()
    {
        return Cache::remember('settings.public', 600, function () {
            return Setting::pluck('value', 'key');
        });
    }
}
