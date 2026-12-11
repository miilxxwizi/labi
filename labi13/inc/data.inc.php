<?php
$welcome = 'Добро пожаловать';
$leftMenu = [
    ['link' => 'Домой', 'href' => 'index.php'],
    ['link' => 'О нас', 'href' => 'index.php?id=about'],
    ['link' => 'Контакты', 'href' => 'index.php?id=contact'],
    ['link' => 'Таблица умножения', 'href' => 'index.php?id=table'],
    ['link' => 'Калькулятор', 'href' => 'index.php?id=calc']
];

$pages = [
    'about' => ['title' => 'О сайте', 'header' => 'О нашем сайте', 'file' => 'about.php'],
    'contact' => ['title' => 'Контакты', 'header' => 'Обратная связь', 'file' => 'contact.php'],
    'table' => ['title' => 'Таблица умножения', 'header' => 'Таблица умножения', 'file' => 'table.php'],
    'calc' => ['title' => 'Онлайн калькулятор', 'header' => 'Калькулятор', 'file' => 'calc.php']
];

$id = strtolower(strip_tags(trim($_GET['id'] ?? '')));
$title = $pages[$id]['title'] ?? 'Сайт нашей школы';
$header = $pages[$id]['header'] ?? "$welcome, Гость!";
?>
