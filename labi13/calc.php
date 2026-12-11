<h2>Калькулятор</h2>
<form method="get" action="index.php">
    <input type="hidden" name="id" value="calc">
    <input type="number" name="a" value="<?= htmlspecialchars($_GET['a'] ?? '') ?>">
    <select name="operation">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select>
    <input type="number" name="b" value="<?= htmlspecialchars($_GET['b'] ?? '') ?>">
    <button type="submit">Посчитать</button>
</form>
<?php
if (isset($_GET['a'], $_GET['b'])) {
    $a = (float) $_GET['a'];
    $b = (float) $_GET['b'];
    $operation = $_GET['operation'] ?? '+';
    $result = null;

    switch ($operation) {
        case '+': $result = $a + $b; break;
        case '-': $result = $a - $b; break;
        case '*': $result = $a * $b; break;
        case '/': $result = $b != 0 ? $a / $b : 'На ноль делить нельзя'; break;
    }

    echo '<p>Результат: ' . htmlspecialchars((string) $result) . '</p>';
}
?>
