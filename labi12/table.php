<?php
$cols = 5;
$rows = 5;
$color = 'lightblue';

function drawTable($cols, $rows, $color) {
    echo '<table border="1" cellpadding="8">';

    for ($row = 1; $row <= $rows; $row++) {
        echo '<tr>';

        for ($col = 1; $col <= $cols; $col++) {
            $value = $row * $col;

            if ($row == 1 || $col == 1) {
                echo '<th style="background-color: ' . htmlspecialchars($color) . '">' . $value . '</th>';
            } else {
                echo '<td>' . $value . '</td>';
            }
        }

        echo '</tr>';
    }

    echo '</table>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
</head>
<body>
    <h1>Таблица умножения</h1>
    <?php drawTable($cols, $rows, $color); ?>
</body>
</html>
