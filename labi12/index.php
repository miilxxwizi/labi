<?php
$leftMenu = [
    ['link' => 'Домой', 'href' => 'index.php'],
    ['link' => 'О нас', 'href' => 'about.php'],
    ['link' => 'Контакты', 'href' => 'contact.php'],
    ['link' => 'Таблица умножения', 'href' => 'table.php'],
    ['link' => 'Калькулятор', 'href' => 'calc.php']
];

function drawMenu($menu, $vertical = true) {
    $style = $vertical ? '' : ' style="display: inline-block; margin-right: 15px"';

    echo '<ul>';
    foreach ($menu as $item) {
        echo '<li' . $style . '><a href="' . htmlspecialchars($item['href']) . '">' . htmlspecialchars($item['link']) . '</a></li>';
    }
    echo '</ul>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Сайт нашей школы</title>
</head>
<body>
    <h1>Сайт нашей школы</h1>
    <?php drawMenu($leftMenu); ?>
    <p>Добро пожаловать на сайт нашей школы!</p>
</body>
</html>
