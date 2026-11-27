<?php

declare(strict_types=1);

/**
 * Меняет местами значения двух переменных, переданных по ссылке.
 *
 * @param mixed $x Первая переменная
 * @param mixed $y Вторая переменная
 * @return void
 */
$swap = function(&$x, &$y) {
    $temp = $x;
    $x = $y;
    $y = $temp;
};

$a = 5;
$b = 8;

function map(array $array, callable $callback): array
{
    $result = [];

    foreach ($array as $key => $value) {
        $result[$key] = $callback($value);
    }

    return $result;
}

$numbers = [1, 2, 3, 4, 5];
$squares = map($numbers, fn($x) => $x * $x);
// Проверка задания 1
$a = 5;
$b = 8;
$swap($a, $b);

var_dump(5 === $b); // bool(true)
var_dump(8 === $a); // bool(true)
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Функция swap и map</title>
</head>
<body>
	<h1>Обмен значений через анонимную функцию</h1>
    <?php
        echo "До вызова: a = $a, b = $b<br>";

        $swap($a, $b);

        echo "После вызова: a = $a, b = $b<br>";
        echo 'Проверка 5 === $b: ' . var_export(5 === $b, true) . '<br>';
        echo 'Проверка 8 === $a: ' . var_export(8 === $a, true) . '<br>';
	?>
    
	<h1>Своя функция map</h1>
	<p>Исходный массив:</p>
	<pre><?php print_r($numbers); ?></pre>

	<p>Квадраты элементов:</p>
	<pre><?php print_r($squares); ?></pre>

	<p>Исходный массив не изменился:</p>
	<pre><?php print_r($numbers); ?></pre>
</body>
</html>