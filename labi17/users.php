<?php
spl_autoload_register(function ($class) {
    include __DIR__ . '/classes/' . $class . '.php';
});

echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Пользователи</title><style>body{max-width:760px;margin:40px auto;padding:0 20px;font-family:"Segoe UI",system-ui,sans-serif;line-height:1.6;color:#1f2937;background:#f4f6fb}p{margin:10px 0;padding:12px 16px;background:#fff;border-radius:10px;box-shadow:0 2px 8px rgba(31,41,55,.08)}pre{padding:16px;background:#1f2937;color:#e5e7eb;border-radius:10px}</style></head><body>';

$user1 = new User('Иван Петров', 'ivan', '12345');
$user2 = new User('Анна Смирнова', 'anna', 'qwerty');
$user3 = new User('Олег Ким', 'oleg', 'pass777');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Камиль Нурмагамбетов', 'admin', 'admin123', 'administrator');
$user->showInfo();

echo '<pre>';
print_r($user->getInfo());
echo '</pre>';

echo '<p>auth("admin", "admin123"): ';
var_dump($user->auth('admin', 'admin123'));
echo '</p><p>auth("admin", "000"): ';
var_dump($user->auth('admin', '000'));
echo '</p>';

echo '<p>Всего обычных пользователей: ' . User::$count . '</p>';
echo '<p>Всего супер-пользователей: ' . SuperUser::$count . '</p>';
