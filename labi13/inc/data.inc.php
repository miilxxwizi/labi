<?php
$months = ['январь', 'февраль', 'март', 'апрель', 'май', 'июнь', 'июль', 'август', 'сентябрь', 'октябрь', 'ноябрь', 'декабрь'];
$day = date('d');
$mon = $months[date('n') - 1];
$year = date('Y');

$hour = (int) date('G');

if ($hour >= 0 && $hour < 6) {
  $welcome = 'Доброй ночи';
} elseif ($hour >= 6 && $hour < 12) {
  $welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
  $welcome = 'Добрый день';
} elseif ($hour >= 18 && $hour < 23) {
  $welcome = 'Добрый вечер';
} else {
  $welcome = 'Доброй ночи';
}

$leftMenu = [
  ['link' => 'Домой', 'href' => 'index.php'],
  ['link' => 'О нас', 'href' => 'index.php?id=about'],
  ['link' => 'Контакты', 'href' => 'index.php?id=contact'],
  ['link' => 'Таблица умножения', 'href' => 'index.php?id=table'],
  ['link' => 'Калькулятор', 'href' => 'index.php?id=calc']
];
