<?php

// GET api/holidays.php?country=BA&year=2027 -> JSON

require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;
use App\NagerDateClient;

date_default_timezone_set('Europe/Sarajevo');
header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $data): never
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$country = $_GET['country'] ?? 'BA';
$country = is_string($country) ? strtoupper($country) : '';
if (!Holidays::isSupported($country)) {
    respond(400, ['error' => 'Unknown country']);
}

$year = filter_var($_GET['year'] ?? date('Y'), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 2000, 'max_range' => 2100],
]);
if ($year === false) {
    respond(400, ['error' => 'Year must be between 2000 and 2100']);
}

try {
    $baseUrl = getenv('HOLIDAYS_API_URL'); // optional, for local testing only
    $client = $baseUrl ? new NagerDateClient($baseUrl) : new NagerDateClient();
    $holidays = Holidays::summarize($client->publicHolidays($year, $country));
} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(502, ['error' => 'The holiday service is not available right now']);
}

respond(200, [
    'country' => Holidays::COUNTRIES[$country],
    'year' => $year,
    'next' => Holidays::next($holidays, date('Y-m-d')),
    'holidays' => $holidays,
]);
