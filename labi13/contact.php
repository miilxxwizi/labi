<h2>Обратная связь</h2>
<?php
$postSize = ini_get('post_max_size');
$unit = strtolower(substr($postSize, -1));
$bytes = (int) $postSize;

switch ($unit) {
    case 'g':
        $bytes *= 1024;
    case 'm':
        $bytes *= 1024;
    case 'k':
        $bytes *= 1024;
}
?>
<form method="post">
    <label>Ваше имя <input type="text" name="name"></label>
    <button type="submit">Отправить</button>
</form>
<p>Максимальный размер отправляемых данных <?= $bytes ?> байт.</p>
