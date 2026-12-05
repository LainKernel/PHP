<?php
declare(strict_types=1);

require_once 'config.php';


function clearData(mysqli $link, string $data): string
{
    $data = trim($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return mysqli_real_escape_string($link, $data);
}

$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if (!$link) {
    die('Ошибка подключения к БД: ' . mysqli_connect_error());
}

mysqli_set_charset($link, DB_CHARSET);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clearData($link, $_POST['name'] ?? '');
    $email = clearData($link, $_POST['email'] ?? '');
    $msg = clearData($link, $_POST['msg'] ?? '');

    if ($name !== '' && $email !== '' && $msg !== '') {
        $sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
        mysqli_query($link, $sql);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['del'])) {
    $delId = (int)$_GET['del'];

    if ($delId > 0) {
        $sql = "DELETE FROM msgs WHERE id = $delId";
        mysqli_query($link, $sql);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

Ваше имя:<br>
<input type="text" name="name" required><br>
Ваш E-mail:<br>
<input type="email" name="email" required><br>
Сообщение:<br>
<textarea name="msg" cols="50" rows="5" required></textarea><br>
<br>
<input type="submit" value="Добавить!">

</form>

<?php
$sql = "SELECT id, name, email, msg FROM msgs ORDER BY id DESC";
$result = mysqli_query($link, $sql);

mysqli_close($link);

if ($result) {
    $count = mysqli_num_rows($result);
    echo "<p>Всего записей в гостевой книге: <strong>$count</strong></p>";

    while ($row = mysqli_fetch_assoc($result)) {
        $id = (int)$row['id'];
        echo '<hr>';
        echo "<p><strong><a href='mailto:{$row['email']}'>{$row['name']}</a></strong> написал(а):</p>";
        echo '<p>' . nl2br($row['msg']) . '</p>';
        echo "<p><a href='{$_SERVER['PHP_SELF']}?del=$id' onclick=\"return confirm('Вы действительно хотите удалить эту запись?');\">Удалить</a></p>";
    }
}
?>

</body>
</html>
