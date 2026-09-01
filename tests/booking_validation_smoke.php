<?php
function validateBookingInput(int $travelers, string $travelDate): array
{
    $errors = [];

    if ($travelers < 1 || $travelers > 20) {
        $errors[] = 'Please choose between 1 and 20 travelers.';
    }

    $today = new DateTime('today');
    $parsedDate = DateTime::createFromFormat('!Y-m-d', $travelDate);
    if (!$travelDate || !$parsedDate || $parsedDate->format('Y-m-d') !== $travelDate) {
        $errors[] = 'Please choose a valid travel date.';
    } elseif ($parsedDate <= $today) {
        $errors[] = 'Travel date must be at least one day from today.';
    }

    return $errors;
}

$tomorrow = (new DateTime('tomorrow'))->format('Y-m-d');
$today = (new DateTime('today'))->format('Y-m-d');
$yesterday = (new DateTime('yesterday'))->format('Y-m-d');

$cases = [
    'valid minimum' => [1, $tomorrow, false],
    'valid maximum' => [20, $tomorrow, false],
    'zero travelers' => [0, $tomorrow, true],
    'too many travelers' => [21, $tomorrow, true],
    'today is rejected' => [2, $today, true],
    'past date is rejected' => [2, $yesterday, true],
    'malformed date is rejected' => [2, '2026-99-99', true],
];

$failed = 0;
foreach ($cases as $name => [$travelers, $date, $shouldFail]) {
    $errors = validateBookingInput($travelers, $date);
    $failedCase = $shouldFail ? empty($errors) : !empty($errors);
    printf("%-28s %s\n", $name, $failedCase ? 'FAIL' : 'PASS');
    if ($failedCase) {
        $failed++;
    }
}

exit($failed === 0 ? 0 : 1);
