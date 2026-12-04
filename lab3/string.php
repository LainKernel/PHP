<?php

$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'Андрей';
$email = 'nikish@andr.ru';
$code = '<?=$login?>';

/**
 * 
 *
 * @param string 
 * @return bool 
 */
function isStrongPassword(string $password): bool
{
    if (strlen($password) < 8) {
        return false;
    }

    $hasUpper = preg_match('/[A-Z]/', $password) === 1;
    $hasLower = preg_match('/[a-z]/', $password) === 1;
    $hasDigit = preg_match('/[0-9]/', $password) === 1;

    return $hasUpper && $hasLower && $hasDigit;
}
?>
<!doctype html>
<html lang="ru">
<head>
	<meta charset="utf-8">
	<title>Использование функций обработки строк</title>
</head>
<body>

<?php

$login = strtolower(trim($login));
echo "<p>Логин: <strong>{$login}</strong></p>";

$passwordStatus = isStrongPassword($password) ? 'надёжный' : 'слишком простой';
echo "<p>Пароль ({$password}): <strong>{$passwordStatus}</strong></p>";

$name = mb_ucfirst($name);
echo "<p>Имя: <strong>{$name}</strong></p>";

$isValidEmail = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
echo "<p>Email ({$email}): <strong>" . ($isValidEmail ? 'корректный' : 'некорректный') . "</strong></p>";

echo '<p>Код: <code>' . htmlspecialchars($code) . '</code></p>';
?>

</body>
</html>
