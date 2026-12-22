<?php

namespace App\Support;

class LocalizedText
{
    public static function value(mixed $translation, mixed $english): string
    {
        if (is_string($translation) && trim($translation) !== '') {
            return $translation;
        }

        return is_string($english) ? $english : '';
    }
}
