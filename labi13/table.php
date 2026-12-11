<?php
$cols = 10;
$rows = 10;
$color = 'yellow';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cols = min(10, abs((int) ($_POST['cols'] ?? 0))) ?: 10;
    $rows = min(10, abs((int) ($_POST['rows'] ?? 0))) ?: 10;
    $color = trim(strip_tags($_POST['color'] ?? '')) ?: 'yellow';
}
?>
<h2>Таблица умножения</h2>
<form method="post" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
    <label>Столбцы <input type="number" name="cols" min="1" max="10" value="<?= $cols ?>"></label>
    <label>Строки <input type="number" name="rows" min="1" max="10" value="<?= $rows ?>"></label>
    <label>Цвет <input type="text" name="color" value="<?= htmlspecialchars($color) ?>"></label>
    <button type="submit">Показать</button>
</form>
<?php drawTable($cols, $rows, $color); ?>
