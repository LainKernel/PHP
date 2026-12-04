<?php

$day = 2;
switch ($day) {
    case 1:
    case 2:
    case 3:
    case 4:
    case 5:
        $result = 'Это рабочий день';
        break;
    case 6:
    case 7:
        $result = 'Это выходной день';
        break;
    default:
        $result = 'Неизвестный день';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Конструкция switch</title>
</head>
<body>
	<h1>Конструкция switch</h1>
	<p><?= $result ?></p>
</body>
</html>
