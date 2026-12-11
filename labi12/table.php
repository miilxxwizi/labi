<?php
$cols = abs((int) ($_GET['cols'] ?? 0));
$rows = abs((int) ($_GET['rows'] ?? 0));
$color = trim(strip_tags($_GET['color'] ?? ''));
$cols = ($cols) ? min($cols, 30) : 10;
$rows = ($rows) ? min($rows, 30) : 10;
$color = ($color) ? $color : 'yellow';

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
?>
<!DOCTYPE html>
<html>

<head>
  <title>Таблица умножения</title>
  <meta charset="utf-8" />
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <div id="header">
    <img src="logo.gif" width="187" height="29" alt="Наш логотип" class="logo" />
    <span class="slogan">приходите к нам учиться</span>
  </div>

  <div id="content">
    <h1>Таблица умножения</h1>
    <form action='' method='get'>
      <label>Количество колонок: </label>
      <br />
      <input name='cols' type='text' value="<?= $cols ?>" />
      <br />
      <label>Количество строк: </label>
      <br />
      <input name='rows' type='text' value="<?= $rows ?>" />
      <br />
      <label>Цвет: </label>
      <br />
      <input name='color' type='text' value="<?= htmlspecialchars($color) ?>" />
      <br />
      <br />
      <input type='submit' value='Создать' />
    </form>
    <?php drawTable($cols, $rows, $color); ?>
  </div>
  <div id="nav">
    <h2>Навигация по сайту</h2>
    <ul>
      <li><a href='index.php'>Домой</a></li>
      <li><a href='about.php'>О нас</a></li>
      <li><a href='contact.php'>Контакты</a></li>
      <li><a href='table.php'>Таблица умножения</a></li>
      <li><a href='calc.php'>Калькулятор</a></li>
    </ul>
  </div>
  <div id="footer">
    &copy; Супер Мега Веб-мастер, 2000 &ndash; 2026
  </div>
</body>

</html>
