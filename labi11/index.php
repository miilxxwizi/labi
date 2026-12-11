<?php
$leftMenu = [
    ['link' => 'Домой', 'href' => 'index.php'],
    ['link' => 'О нас', 'href' => 'about.php'],
    ['link' => 'Контакты', 'href' => 'contact.php'],
    ['link' => 'Таблица умножения', 'href' => 'table.php'],
    ['link' => 'Калькулятор', 'href' => 'calc.php']
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Сайт нашей школы</title>
</head>
<body>
    <h1>Сайт нашей школы</h1>
    <nav>
        <ul>
            <?php foreach ($leftMenu as $item) { ?>
                <li><a href="<?= htmlspecialchars($item['href']) ?>"><?= htmlspecialchars($item['link']) ?></a></li>
            <?php } ?>
        </ul>
    </nav>
    <p>Добро пожаловать на сайт нашей школы!</p>
</body>
</html>
