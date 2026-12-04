<?php

declare(strict_types=1);

// Устанавливаем часовой пояс (например, Москва)
date_default_timezone_set('Europe/Moscow');


$now = time();

// Укажите дату вашего ближайшего дня рождения (час, минута, секунда, месяц, день, год)
$birthday = mktime(0, 0, 0, 12, 25, 2026);
// Если день рождения в текущем году уже прошёл, раскомментируйте строку ниже:
// if ($birthday < $now) { $birthday = mktime(0, 0, 0, 12, 25, (int)date('Y') + 1); }

$dateInfo = getdate($now);
$hour = $dateInfo['hours'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Использование функций даты и времени</title>
</head>
<body>
	<h1>Использование функций даты и времени</h1>
	<?php


	if ($hour >= 0 && $hour < 6) {
		$welcome = 'Доброй ночи';
	} elseif ($hour >= 6 && $hour < 12) {
		$welcome = 'Доброе утро';
	} elseif ($hour >= 12 && $hour < 18) {
		$welcome = 'Добрый день';
	} elseif ($hour >= 18 && $hour < 23) {
		$welcome = 'Добрый вечер';
	} else {
		$welcome = 'Доброй ночи';
	}

	echo "<p><strong>{$welcome}</strong></p>";

	setlocale(LC_ALL, 'ru_RU.UTF-8');

	$formatter = datefmt_create(
		'ru_RU',
		IntlDateFormatter::FULL,
		IntlDateFormatter::MEDIUM,
		'Europe/Moscow',
		IntlDateFormatter::GREGORIAN,
		"'Сегодня' d MMMM y 'года,' EEEE HH:mm:ss"
	);

	echo '<p>' . datefmt_format($formatter, $now) . '</p>';

	
	$diff = $birthday - $now;

	if ($diff > 0) {
		$days = intdiv($diff, 86400);
		$hours = intdiv($diff % 86400, 3600);
		$minutes = intdiv($diff % 3600, 60);
		$seconds = $diff % 60;

		echo "<p>До моего дня рождения осталось {$days} дн., {$hours} ч., {$minutes} мин., {$seconds} сек.</p>";
	} else {
		echo '<p>День рождения уже наступил или прошёл в этом году!</p>';
	}
	?>
</body>
</html>
