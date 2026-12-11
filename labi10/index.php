<?php
$day = date('d');
$month = date('m');
$year = date('Y');
$hour = (int) date('G');

if ($hour < 6) {
    $welcome = 'Доброй ночи';
} elseif ($hour < 12) {
    $welcome = 'Доброе утро';
} elseif ($hour < 18) {
    $welcome = 'Добрый день';
} elseif ($hour < 24) {
    $welcome = 'Добрый вечер';
} else {
    $welcome = 'Доброй ночи';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Сайт нашей школы</title>
</head>
<body>
    <h1><?= $welcome ?>, Гость!</h1>
    <blockquote>Сегодня <?= $day ?> число, <?= $month ?> месяц, <?= $year ?> год.</blockquote>
    <h3>Зачем мы ходим в школу?</h3>
    <p>В школе мы учимся читать, считать и узнавать новое.</p>
    <footer><?= $year ?></footer>
</body>
</html>
