<?php

namespace App\Support;

class Money
{
    public static function format(float|int|string $amount): string
    {
        $formatted = number_format((float) $amount, 2);

        return '৳ '.self::digits($formatted);
    }

    public static function digits(string|int|float|null $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = (string) $value;

        if (app()->getLocale() !== 'bn') {
            return $value;
        }

        return strtr($value, array_combine(str_split('0123456789'), ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯']));
    }
}
