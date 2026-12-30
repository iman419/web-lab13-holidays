<?php

namespace App;

use RuntimeException;

/** The only class that talks to the public API (https://date.nager.at). */
class NagerDateClient
{
    public function __construct(private string $baseUrl = 'https://date.nager.at/api/v3')
    {
    }

    /** Returns the raw list of holidays, exactly as the API sends it. */
    public function publicHolidays(int $year, string $countryCode): array
    {
        $url = "{$this->baseUrl}/PublicHolidays/{$year}/{$countryCode}";
        $context = stream_context_create(['http' => ['timeout' => 8]]);

        // false when the API cannot be reached, but also when it answers with an error (4xx, 5xx)
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new RuntimeException("Nager.Date request failed: {$url}");
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new RuntimeException('Nager.Date returned invalid JSON');
        }

        return $data;
    }
}
