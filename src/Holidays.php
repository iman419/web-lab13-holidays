<?php

namespace App;

use DateTimeImmutable;

/** Pure functions: no network and no database, so they are easy to test. */
class Holidays
{
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'ME' => 'Montenegro',
        'SI' => 'Slovenia',
        'AT' => 'Austria',
        'DE' => 'Germany',
    ];

    public static function isSupported(string $countryCode): bool
    {
        return isset(self::COUNTRIES[$countryCode]);
    }

    /** Keeps only what the page needs and skips entries without a date. */
    public static function summarize(array $raw): array
    {
        $holidays = [];
        foreach ($raw as $item) {
            if (empty($item['date'])) {
                continue;
            }
            $name = $item['name'] ?? 'Unknown holiday';
            $holidays[] = [
                'date' => $item['date'],
                'weekday' => (new DateTimeImmutable($item['date']))->format('l'),
                'name' => $name,
                'localName' => $item['localName'] ?? $name,
            ];
        }

        return $holidays;
    }

    /** The first holiday on or after $today (Y-m-d), or null if none is left. */
    public static function next(array $holidays, string $today): ?array
    {
        $upcoming = array_filter($holidays, fn (array $h) => $h['date'] >= $today);
        if ($upcoming === []) {
            return null;
        }
        usort($upcoming, fn (array $a, array $b) => $a['date'] <=> $b['date']);

        $next = $upcoming[0];
        $next['daysLeft'] = (new DateTimeImmutable($today))
            ->diff(new DateTimeImmutable($next['date']))->days;

        return $next;
    }
}
