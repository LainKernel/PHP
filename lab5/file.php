<?php

declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Установите константу для хранения имени файла
- Проверьте, отправлялась ли форма и корректно ли отправлены данные из формы
- В случае, если форма была отправлена, отфильтруйте полученные значения 
  с помощью функций trim(), strip_tags(), htmlspecialchars()
- Сформируйте строку для записи с файл
- Откройте соединение с файлом и запишите в него сформированную строку
- Используя функцию header() выполните перезапрос текущей страницы 
  (чтобы избавиться от данных, отправленных методом POST)
*/


const USER_FILE = __DIR__ . '/db/users.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = htmlspecialchars(strip_tags(trim((string) ($_POST['fname'] ?? ''))), ENT_QUOTES, 'UTF-8');
    $lname = htmlspecialchars(strip_tags(trim((string) ($_POST['lname'] ?? ''))), ENT_QUOTES, 'UTF-8');

    if ($fname !== '' && $lname !== '') {
        $line = "{$fname} {$lname}" . PHP_EOL;

        $handle = fopen(USER_FILE, 'a');
        if ($handle !== false) {
            fwrite($handle, $line);
            fclose($handle);
        }

        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с файлами</title>
</head>
<body>

<h1>Заполните форму</h1>

<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>">

Имя: <input type="text" name="fname"><br>
Фамилия: <input type="text" name="lname"><br>

<br>

<input type="submit" value="Отправить!">

</form>

<?php
if (is_file(USER_FILE)) {
    $lines = file(USER_FILE, FILE_IGNORE_NEW_LINES);

    if ($lines !== false) {
        echo '<hr>';
        foreach ($lines as $index => $userLine) {
            $num = $index + 1;
            echo "<p><code>{$num} {$userLine}</code></p>";
        }
        echo '<p>Размер файла: ' . filesize(USER_FILE) . ' байт</p>';
    }
}
?>

</body>
</html>
