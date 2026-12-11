<?php
$size = ini_get('post_max_size');
$unit = strtolower(substr($size, -1));
$number = (int) $size;

switch ($unit) {
    case 'g':
        $number *= 1024;
    case 'm':
        $number *= 1024;
    case 'k':
        $number *= 1024;
}

$size = $number;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты</title>
</head>
<body>
    <h1>Обратная связь</h1>
    <form method="post">
        <label>Ваше имя <input type="text" name="name"></label>
        <button type="submit">Отправить</button>
    </form>
    <p>Максимальный размер отправляемых данных <?= $size ?> байт.</p>
</body>
</html>
