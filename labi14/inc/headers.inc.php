<?php
$title = 'Супер-мега сайт';
$header = "Добро пожаловать на наш сайт!";
$id = strtolower(strip_tags(trim(is_string($_GET['id'] ?? null) ? $_GET['id'] : '')));