<?php

declare(strict_types=1);

date_default_timezone_set('Europe/Moscow');

/*
ЗАДАНИЕ 1
- Инициализируйте переменную для подсчета количества посещений
- Если соответствующие данные передавались через куки
  сохраняйте их в эту переменную 
- Нарастите счетчик посещений
- Инициализируйте переменную для хранения значения последнего посещения страницы
- Если соответствующие данные передавались из куки, отфильтруйте их и сохраните в эту переменную.
  Для фильтрации используйте функции trim(), htmlspecialchars()
- С помощью функции setcookie() установите соответствующие куки.  Задайте время хранения куки 1 сутки. 
  Для задания времени последнего посещения страницы используйте функцию date()
*/

$visitCounter = 0;
if (isset($_COOKIE['visitCounter'])) {
    $visitCounter = (int) $_COOKIE['visitCounter'];
}
$visitCounter++;

$lastVisit = '';
if (isset($_COOKIE['lastVisit'])) {
    $lastVisit = htmlspecialchars(trim((string) $_COOKIE['lastVisit']));
}

// Устанавливаем куки на 1 сутки (86400 секунд)
setcookie('visitCounter', (string) $visitCounter, time() + 86400);
setcookie('lastVisit', date('d/m/Y H:i:s'), time() + 86400);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
</head>
<body>

<h1>Последний визит</h1>

<?php
/*
ЗАДАНИЕ 2
- Выводите информацию о количестве посещений и дате последнего посещения
*/

if ($visitCounter === 1) {
    echo '<h2>Добро пожаловать!</h2>';
} else {
    echo "<h2>Вы здесь уже {$visitCounter} раз</h2>";
    if ($lastVisit !== '') {
        echo "<p>Последнее посещение: {$lastVisit}</p>";
    }
}
?>

</body>
</html>
