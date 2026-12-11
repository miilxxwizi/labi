<?php
$result = '';
$src = $_POST;

if (isset($src['num1'])) {
  $num1 = str_replace(',', '.', trim($src['num1']));
  $num2 = str_replace(',', '.', trim($src['num2'] ?? ''));
  $operator = trim($src['operator'] ?? '');

  if (!is_numeric($num1) || !is_numeric($num2)) {
    $result = 'Введите два числа.';
  } elseif (!in_array($operator, ['+', '-', '*', '/'])) {
    $result = 'Неизвестный оператор. Допустимы: + - * /';
  } elseif ($operator == '/' && $num2 == 0) {
    $result = 'Делить на ноль нельзя.';
  } else {
    $result = "$num1 $operator $num2 = " . calculate($num1, $operator, $num2);
  }
}
?>
<form action='<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>' method='post'>
  <label>Число 1:</label>
  <br />
  <input name='num1' type='text' value="<?= htmlspecialchars($_POST['num1'] ?? '') ?>" />
  <br />
  <label>Оператор (+, -, *, /): </label>
  <br />
  <input name='operator' type='text' value="<?= htmlspecialchars($_POST['operator'] ?? '') ?>" />
  <br />
  <label>Число 2: </label>
  <br />
  <input name='num2' type='text' value="<?= htmlspecialchars($_POST['num2'] ?? '') ?>" />
  <br />
  <br />
  <input type='submit' value='Считать'>
</form>
<?php
if ($result !== '') {
  echo "<p><b>$result</b></p>";
}
?>
