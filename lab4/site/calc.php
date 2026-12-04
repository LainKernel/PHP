<?php
$result = null;
$num1Input = '';
$num2Input = '';
$operator = '+';
$allowedOperators = ['+', '-', '*', '/'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1Input = trim((string) ($_POST['num1'] ?? ''));
    $num2Input = trim((string) ($_POST['num2'] ?? ''));
    $operator = trim((string) ($_POST['operator'] ?? '+'));

    $num1 = filter_var($num1Input, FILTER_VALIDATE_FLOAT);
    $num2 = filter_var($num2Input, FILTER_VALIDATE_FLOAT);

    if ($num1 === false || $num2 === false) {
        $result = 'Ошибка: введите корректные числа!';
    } elseif (!in_array($operator, $allowedOperators, true)) {
        $result = 'Ошибка: выберите допустимый оператор!';
    } else {
        $result = match ($operator) {
            '+' => "$num1 + $num2 = " . ($num1 + $num2),
            '-' => "$num1 - $num2 = " . ($num1 - $num2),
            '*' => "$num1 * $num2 = " . ($num1 * $num2),
            '/' => $num2 == 0
                ? 'Ошибка: на ноль делить нельзя!'
                : "$num1 / $num2 = " . ($num1 / $num2),
        };
    }
}
?>
<!-- Область основного контента -->
<?php if (isset($result)): ?>
  <p><strong>Результат: <?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?></strong></p>
<?php endif; ?>

<form action="<?= htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8') ?>" method="post">
  <label>Число 1:</label>
  <br>
  <input name="num1" type="number" step="any" required value="<?= htmlspecialchars($num1Input, ENT_QUOTES, 'UTF-8') ?>">
  <br>
  <label>Оператор: </label>
  <br>
  <select name="operator" required>
    <?php foreach ($allowedOperators as $op): ?>
      <option value="<?= $op ?>" <?= $operator === $op ? 'selected' : '' ?>><?= $op ?></option>
    <?php endforeach; ?>
  </select>
  <br>
  <label>Число 2: </label>
  <br>
  <input name="num2" type="number" step="any" required value="<?= htmlspecialchars($num2Input, ENT_QUOTES, 'UTF-8') ?>">
  <br>
  <br>
  <input type="submit" value="Считать">
</form>
<!-- Область основного контента -->
