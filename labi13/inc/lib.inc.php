<?php
function drawMenu($menu, $vertical = true) {
    $style = $vertical ? '' : ' style="display: inline-block; margin-right: 15px"';

    echo '<ul>';
    foreach ($menu as $item) {
        echo '<li' . $style . '><a href="' . htmlspecialchars($item['href']) . '">' . htmlspecialchars($item['link']) . '</a></li>';
    }
    echo '</ul>';
}

function drawTable($cols, $rows, $color) {
    echo '<table border="1" cellpadding="8">';

    for ($row = 1; $row <= $rows; $row++) {
        echo '<tr>';

        for ($col = 1; $col <= $cols; $col++) {
            $value = $row * $col;
            $cellColor = ($row == 1 || $col == 1) ? $color : 'white';

            if ($row == 1 || $col == 1) {
                echo '<th style="background-color: ' . htmlspecialchars($cellColor) . '">' . $value . '</th>';
            } else {
                echo '<td>' . $value . '</td>';
            }
        }

        echo '</tr>';
    }

    echo '</table>';
}
?>
