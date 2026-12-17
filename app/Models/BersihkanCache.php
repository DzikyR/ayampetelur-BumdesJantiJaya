<?php

namespace App\Models;

use App\Support\PageCache;

trait BersihkanCache
{
    protected static function bootBersihkanCache(): void
    {
        static::saved(fn () => PageCache::flush());
        static::deleted(fn () => PageCache::flush());
    }
}
