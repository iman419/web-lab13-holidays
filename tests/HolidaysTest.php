<?php

namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [[
            'date' => '2027-03-01',
            'localName' => 'Dan nezavisnosti',
            'name' => 'Independence Day',
            'countryCode' => 'BA',
            'global' => false,
            'types' => ['Public'],
        ]];

        $this->assertSame(
            [[
                'date' => '2027-03-01',
                'weekday' => 'Monday',
                'name' => 'Independence Day',
                'localName' => 'Dan nezavisnosti',
            ]],
            Holidays::summarize($raw)
        );
    }

    public function test_summarize_of_an_empty_answer_is_empty(): void
    {
        $this->assertSame([], Holidays::summarize([]));
    }

    public function test_summarize_handles_missing_fields(): void
    {
        $result = Holidays::summarize([
            ['name' => 'No date'],
            ['date' => '2027-01-01', 'name' => "New Year's Day"],
        ]);

        $this->assertCount(1, $result);
        $this->assertSame("New Year's Day", $result[0]['localName']);
    }

    public function test_next_returns_the_first_upcoming_holiday(): void
    {
        $holidays = [
            ['date' => '2027-01-01', 'name' => "New Year's Day"],
            ['date' => '2027-05-01', 'name' => 'Labour Day'],
            ['date' => '2027-03-01', 'name' => 'Independence Day'],
        ];

        $next = Holidays::next($holidays, '2027-02-27');

        $this->assertSame('Independence Day', $next['name']);
        $this->assertSame(2, $next['daysLeft']);
    }

    public function test_next_is_null_when_no_holiday_is_left(): void
    {
        $holidays = [['date' => '2027-01-01', 'name' => "New Year's Day"]];

        $this->assertNull(Holidays::next($holidays, '2027-12-31'));
    }

    public function test_only_listed_countries_are_supported(): void
    {
        $this->assertTrue(Holidays::isSupported('BA'));
        $this->assertFalse(Holidays::isSupported('XX'));
    }
}
