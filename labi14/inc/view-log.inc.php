<?php
if (is_file('log/' . PATH_LOG)) {
    $lines = file('log/' . PATH_LOG);
    echo '<ul>';
    foreach ($lines as $line) {
        list($dt, $page, $ref) = explode('|', trim($line));
        echo '<li>' . date('d-m-Y H:i:s', $dt) . '<br>';
        echo htmlspecialchars($page) . ' -&gt; ' . htmlspecialchars($ref) . '</li>';
    }
    echo '</ul>';
} else {
    echo '<p>Файл журнала не найден.</p>';
}
