<?php

use App\Services\Seo;

if (! function_exists('seo')) {
    function seo(): Seo
    {
        return app(Seo::class);
    }
}
