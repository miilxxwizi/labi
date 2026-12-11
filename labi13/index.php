<?php
require_once 'inc/lib.inc.php';
require_once 'inc/data.inc.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
</head>
<body>
    <?php include 'inc/top.inc.php'; ?>
    <?php include 'inc/menu.inc.php'; ?>
    <main>
        <?php
        if (isset($pages[$id])) {
            include $pages[$id]['file'];
        } else {
            include 'inc/index.inc.php';
        }
        ?>
    </main>
    <?php include 'inc/bottom.inc.php'; ?>
</body>
</html>
