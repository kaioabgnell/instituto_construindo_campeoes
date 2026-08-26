<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Cache;

trait LimpaCacheDaHome
{
    protected static function bootLimpaCacheDaHome(): void
    {
        static::saved(fn () => Cache::forget('home.dados'));
        static::deleted(fn () => Cache::forget('home.dados'));
    }
}
