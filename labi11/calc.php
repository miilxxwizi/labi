<?php
$result = '';
$src = $_GET;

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
    switch ($operator) {
      case '+':
        $answer = $num1 + $num2;
        break;
      case '-':
        $answer = $num1 - $num2;
        break;
      case '*':
        $answer = $num1 * $num2;
        break;
      case '/':
        $answer = $num1 / $num2;
        break;
    }
    $result = "$num1 $operator $num2 = $answer";
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Калькулятор</title>
  <meta charset="utf-8" />
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <div id="header">
    <img src="logo.gif" width="187" height="29" alt="Наш логотип" class="logo" />
    <span class="slogan">приходите к нам учиться</span>
  </div>

  <div id="content">
    <h1>Калькулятор школьника</h1>
    <form action='' method='get'>
      <label>Число 1:</label>
      <br />
      <input name='num1' type='text' value="<?= htmlspecialchars($_GET['num1'] ?? '') ?>" />
      <br />
      <label>Оператор (+, -, *, /): </label>
      <br />
      <input name='operator' type='text' value="<?= htmlspecialchars($_GET['operator'] ?? '') ?>" />
      <br />
      <label>Число 2: </label>
      <br />
      <input name='num2' type='text' value="<?= htmlspecialchars($_GET['num2'] ?? '') ?>" />
      <br />
      <br />
      <input type='submit' value='Считать'>
    </form>
    <?php
    if ($result !== '') {
      echo "<p><b>$result</b></p>";
    }
    ?>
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
