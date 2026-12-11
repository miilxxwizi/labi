<?php
function drawTable($cols, $rows, $color)
{
  $color = htmlspecialchars($color);
  echo "<table border='1' width='200' bgcolor='$color'>";
  for ($i = 1; $i <= $rows; $i++) {
    echo '<tr>';
    for ($j = 1; $j <= $cols; $j++) {
      if ($i == 1 || $j == 1) {
        echo "<td align='center' bgcolor='#cccccc'><b>", $i * $j, '</b></td>';
      } else {
        echo '<td>', $i * $j, '</td>';
      }
    }
    echo '</tr>';
  }
  echo '</table>';
}

function drawMenu($menu, $vertical = true)
{
  if ($vertical) {
    echo '<ul>';
    foreach ($menu as $item) {
      echo "<li><a href='{$item['href']}'>{$item['link']}</a></li>";
    }
    echo '</ul>';
  } else {
    foreach ($menu as $item) {
      echo "<a href='{$item['href']}'>{$item['link']}</a> ";
    }
  }
}

function calculate($num1, $operator, $num2)
{
  switch ($operator) {
    case '+':
      return $num1 + $num2;
    case '-':
      return $num1 - $num2;
    case '*':
      return $num1 * $num2;
    default:
      return $num1 / $num2;
  }
}
