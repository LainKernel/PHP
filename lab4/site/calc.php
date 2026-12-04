<?php

declare(strict_types=1);

$result = null;

/*
ЗАДАНИЕ 1
- Проверьте, была ли корректно отправлена форма
- Если она была отправлена, отфильтруйте полученные значения
- В зависимости от оператора производите различные математические действия
- В случае деления, проверьте, делитель на равенство с нулем (на ноль делить нельзя)
- Сохраните полученный результат вычисления в переменной
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = filter_input(INPUT_POST, 'num1', FILTER_VALIDATE_FLOAT);
    $num2 = filter_input(INPUT_POST, 'num2', FILTER_VALIDATE_FLOAT);
    $operator = trim(strip_tags($_POST['operator'] ?? ''));

    if ($num1 === false || $num1 === null || $num2 === false || $num2 === null) {
        $result = 'Ошибка: введите корректные числа!';
    } else {
        $result = match ($operator) {
            '+' => "$num1 + $num2 = " . ($num1 + $num2),
            '-' => "$num1 - $num2 = " . ($num1 - $num2),
            '*' => "$num1 * $num2 = " . ($num1 * $num2),
            '/' => $num2 == 0
                ? 'Ошибка: на ноль делить нельзя!'
                : "$num1 / $num2 = " . ($num1 / $num2),
            default => 'Ошибка: неизвестный оператор!',
        };
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Калькулятор</title>
</head>
<body>

<h1>Калькулятор</h1>

<?php
/*
ЗАДАНИЕ 2
- Если результат существует, выведите его
*/
if (isset($result)) {
    echo "<p><strong>Результат: {$result}</strong></p>";
}
?>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">

<p><label for="num1">Число 1</label><br>
<input type="text" name="num1" id="num1" required></p>

<p><label for="operator">Оператор</label><br>
<select name="operator" id="operator">
    <option value="+" selected >+</option>
    <option value="-">-</option>
    <option value="*">*</option>
    <option value="/">/</option>
</select></p>

<p><label for="num2">Число 2</label><br>
<input type="text" name="num2" id="num2" required></p>

<button type="submit">Считать!</button>

</form>

</body>
</html>
