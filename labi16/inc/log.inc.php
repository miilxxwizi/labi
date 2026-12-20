<?php
$dt = time();
$page = $_SERVER['REQUEST_URI'] ?? '';
$ref = $_SERVER['HTTP_REFERER'] ?? '';

$page = str_replace(["|", "\r", "\n"], ['%7C', '%0D', '%0A'], $page);
$ref = str_replace(["|", "\r", "\n"], ['%7C', '%0D', '%0A'], $ref);
$path = "$dt|$page|$ref\n";

$logFile = __DIR__ . '/../log/' . PATH_LOG;
if (@file_put_contents($logFile, $path, FILE_APPEND | LOCK_EX) === false) {
    error_log('Не удалось записать журнал посещений.');
}
