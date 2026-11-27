<?php

declare(strict_types=1);

/**
 *
 *
 * @param int $cols Количество столбцов таблицы
 * @param int $rows Количество строк таблицы
 * @param string $color Цвет фона первой строки и первого столбца (CSS-значение)
 * @return int Общее количество вызовов функции
 */
function getTable(int $cols = 5, int $rows = 5, string $color = 'yellow'): int
{
    static $count = 0;
    $count++;

    echo '<table>';
    for ($r = 1; $r <= $rows; $r++) {
        echo '<tr>';
        for ($c = 1; $c <= $cols; $c++) {
            if ($r === 1 || $c === 1) {
                echo "<th style=\"background-color: {$color};\">{$r}</th>";
            } else {
                echo '<td>' . ($r * $c) . '</td>';
            }
        }
        echo '</tr>';
    }
    echo '</table><br>';

    return $count;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Таблица умножения</title>
	<style>
		table {
			border: 2px solid black;
			border-collapse: collapse;
		}

		th,
		td {
			padding: 10px;
			border: 1px solid black;
		}

		th {
			background-color: yellow;
		}
	</style>
</head>
<body> 
	<h1>Таблица умножения</h1>
	<?php
	getTable(4, 6, 'lightgreen');

	getTable();

	getTable(3);


	$totalCalls = getTable(7, 4);

	echo "<p>Всего таблиц отрисовано: <strong>{$totalCalls}</strong></p>";
	?> 
</body>
</html>
