<?php
$visitCounter = 0;
$lastVisit = '';
$now = time();

if (isset($_COOKIE['visitCounter']) && is_string($_COOKIE['visitCounter'])) {
    $visitCounter = filter_var($_COOKIE['visitCounter'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 1000000000]
    ]) ?: 0;
}

$lastTimestamp = 0;
if (isset($_COOKIE['lastVisit']) && is_string($_COOKIE['lastVisit'])) {
    $lastTimestamp = filter_var($_COOKIE['lastVisit'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => $now]
    ]) ?: 0;
}

if (!$lastTimestamp || !$visitCounter) {
    $visitCounter = 0;
    $lastTimestamp = 0;
} else {
    $lastVisit = date('d-m-Y H:i:s', $lastTimestamp);
}

// Куки обновляются только при первом посещении или в новый день.
if (!$lastTimestamp || date('d-m-Y', $lastTimestamp) !== date('d-m-Y', $now)) {
    $visitCounter++;
    $options = [
        'expires' => $now + 30 * 24 * 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ];
    setcookie('visitCounter', (string) $visitCounter, $options);
    setcookie('lastVisit', (string) $now, $options);
}
