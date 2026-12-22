<?php

namespace App\Support;

use DateTimeInterface;

class DisplayDate
{
    public const DATE = 'd/m/Y';

    public const DATE_TIME = 'd/m/Y H:i';

    public const DATE_TIME_SECONDS = 'd/m/Y H:i:s';

    /**
     * @var list<string>
     */
    public const REQUEST_FIELDS = [
        'published_date',
        'date_from',
        'date_to',
        'uploaded_at',
        'closing_date',
        'new_deadline_date',
        'deadline_date',
        'event_date',
        'start_date',
        'end_date',
    ];

    public static function date(DateTimeInterface|string|null $value): string
    {
        return self::format($value, self::DATE);
    }

    public static function dateTime(DateTimeInterface|string|null $value): string
    {
        return self::format($value, self::DATE_TIME);
    }

    public static function dateTimeWithSeconds(DateTimeInterface|string|null $value): string
    {
        return self::format($value, self::DATE_TIME_SECONDS);
    }

    public static function input(DateTimeInterface|string|null $value): string
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        if (! is_string($value) || trim($value) === '') {
            return '';
        }

        $value = trim($value);

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})(?:$|[T ])/', $value, $matches) === 1
            && checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1])) {
            return sprintf('%04d-%02d-%02d', (int) $matches[1], (int) $matches[2], (int) $matches[3]);
        }

        return self::toIso($value) ?? '';
    }

    public static function toIso(string $value): ?string
    {
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $value, $matches) !== 1) {
            return null;
        }

        $day = (int) $matches[1];
        $month = (int) $matches[2];
        $year = (int) $matches[3];

        if (! checkdate($month, $day, $year)) {
            return null;
        }

        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    private static function format(DateTimeInterface|string|null $value, string $format): string
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format($format);
        }

        if (! is_string($value) || trim($value) === '') {
            return '';
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $value) !== 1) {
            return $value;
        }

        $date = date_create($value);

        return $date instanceof DateTimeInterface ? $date->format($format) : $value;
    }
}
