<?php
date_default_timezone_set('Asia/Almaty');
// Задание 1, Упражнение 2: Подключение файла работы с cookie
include 'inc/cookie.inc.php';

// Задание 2, Упражнение 1: Имя файла журнала и подключение скрипта записи
define('PATH_LOG', 'path.log');
include 'inc/log.inc.php';

include 'inc/headers.inc.php';
?>
<!DOCTYPE html>
<html>

<head>
  <title>
    <?=$title?>
  </title>
  <meta charset="utf-8" />
  <link rel="stylesheet" type="text/css" href="inc/style.css" />
</head>

<body>

  <div id="header">
    <!-- Верхняя часть страницы -->
    <span class="logo">Супер-мега сайт</span>
    <span class="slogan">обо всём сразу</span>
    <!-- Верхняя часть страницы -->
  </div>

  <div id="content">
    <!-- Заголовок -->
    <h1><?= $header?></h1>
    <!-- Заголовок -->

    <!-- Задание 1, Упражнение 2: Вывод приветствия в браузер -->
    <p>
      <?php
      if ($visitCounter === 1 && $lastVisit === '') {
          echo 'Спасибо, что зашли на огонек';
      } else {
          echo "Вы зашли к нам {$visitCounter} раз";
          if ($lastVisit !== '') {
              echo "<br>Последнее посещение: {$lastVisit}";
          }
      }
      ?>
    </p>

    <!-- Область основного контента -->
    <?php
      include 'inc/routing.inc.php';
    ?>
    <!-- Область основного контента -->
  </div>
  <div id="nav">
    <!-- Навигация -->
    <h2>Навигация по сайту</h2>
    <ul>
      <li><a href='index.php'>Домой</a>
      </li>
      <li><a href='index.php?id=contact'>Контакты</a>
      </li>
      <li><a href='index.php?id=about'>О нас</a>
      </li>
      <li><a href='index.php?id=info'>Информация</a>
      </li>
      <li><a href='index.php?id=gbook'>Гостевая книга</a>
      </li>
      <!-- Задание 2, Упражнение 1: Пункт меню «Журнал посещений» -->
      <li><a href='index.php?id=log'>Журнал посещений</a>
      </li>
    </ul>
    <!-- Навигация -->
  </div>
  <div id="footer">
    <!-- Нижняя часть страницы -->
    © Супер-мега сайт, 2000 – <?= date('Y')?>
      <!-- Нижняя часть страницы -->
  </div>
</body>

</html>