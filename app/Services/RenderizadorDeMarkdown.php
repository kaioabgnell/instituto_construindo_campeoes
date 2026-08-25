<?php

namespace App\Services;

use League\CommonMark\CommonMarkConverter;

class RenderizadorDeMarkdown
{
    public static function paraHtml(string $markdown): string
    {
        static $conversor = null;
        $conversor ??= new CommonMarkConverter;

        return clean((string) $conversor->convert($markdown));
    }
}
