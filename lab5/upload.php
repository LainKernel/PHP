<?php

declare(strict_types=1);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Загрузка файла на сервер</title>
</head>
 <body>
  <div>
   <?php
/*
ЗАДАНИЕ
- Проверьте, отправлялась ли файл на сервер
- В случае, если файл был отправлен, выведите: имя файла, размер, имя временного файла, тип, код ошибки
- Для проверки типа файла используйте функцию mime_content_type() из модуля Fileinfo
- Если загружен файл типа "image/jpeg", то с помощью функции move_uploaded_file() переместите его в каталог upload. В качестве имени файла используйте его SHA-256 хеш.
*/
   if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
       $file = $_FILES['fupload'];

       if ($file['error'] === UPLOAD_ERR_OK) {
           $fileName = htmlspecialchars($file['name'], ENT_QUOTES, 'UTF-8');
           $fileSize = $file['size'];
           $tmpName = $file['tmp_name'];
           $mimeType = mime_content_type($tmpName);
           $errorCode = $file['error'];

           echo "<p>Имя файла: <strong>{$fileName}</strong></p>";
           echo "<p>Размер файла: <strong>{$fileSize} байт</strong></p>";
           echo "<p>Имя временного файла: <strong>" . htmlspecialchars($tmpName, ENT_QUOTES, 'UTF-8') . "</strong></p>";
           echo "<p>Тип файла (MIME): <strong>{$mimeType}</strong></p>";
           echo "<p>Код ошибки: <strong>{$errorCode}</strong></p>";

           if ($mimeType === 'image/jpeg') {
               $uploadDir = __DIR__ . '/upload';
               if (!is_dir($uploadDir)) {
                   mkdir($uploadDir, 0755, true);
               }

               $hashName = hash_file('sha256', $tmpName) . '.jpg';
               $destination = $uploadDir . '/' . $hashName;

               if (move_uploaded_file($tmpName, $destination)) {
                   echo "<p>Файл успешно сохранён в папку <code>upload/</code> под именем: <strong>{$hashName}</strong></p>";
               } else {
                   echo '<p>Ошибка при перемещении файла в каталог upload.</p>';
               }
           } else {
               echo '<p>Файл не сохранён: допускаются только изображения формата <code>image/jpeg</code>.</p>';
           }
       } else {
           echo "<p>Файл не был загружен. Код ошибки: <strong>{$file['error']}</strong></p>";
       }
   }
   ?>

  </div>
  <form enctype="multipart/form-data"
        action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
    <p>
      <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
      <input type="file"   name="fupload"><br>
      <button type="submit">Загрузить</button>
    </p>
   </form>
 </body>
</html>
