<?php
$logFile = __DIR__ . '/../log/' . PATH_LOG;
if (!is_file($logFile)) {
    echo '<p>Файл журнала не найден.</p>';
} else {
    $lines = @file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        echo '<p>Не удалось прочитать журнал посещений.</p>';
    } elseif (!$lines) {
        echo '<p>Журнал посещений пуст.</p>';
    } else {
        echo '<ul>';
        foreach ($lines as $line) {
            $parts = explode('|', $line, 3);
            if (count($parts) !== 3 || !ctype_digit($parts[0])) {
                continue;
            }
            $dt = date('d-m-Y H:i:s', (int) $parts[0]);
            $page = htmlspecialchars($parts[1], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $ref = htmlspecialchars($parts[2], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            if ($ref === '') {
                $ref = 'Прямой переход';
            }
            echo "<li>$dt - $page &rarr; $ref</li>";
        }
        echo '</ul>';
    }
}
