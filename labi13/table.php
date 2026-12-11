<?php
$cols = abs((int) ($_POST['cols'] ?? 0));
$rows = abs((int) ($_POST['rows'] ?? 0));
$color = trim(strip_tags($_POST['color'] ?? ''));
$cols = ($cols) ? min($cols, 30) : 10;
$rows = ($rows) ? min($rows, 30) : 10;
$color = ($color) ? $color : 'yellow';
?>
<form action='<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>' method='post'>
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
