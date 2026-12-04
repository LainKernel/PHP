<?php
$resultMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim(strip_tags($_POST['subject'] ?? ''));
    $body = trim(strip_tags($_POST['body'] ?? ''));

    if ($subject !== '' && $body !== '') {
        // Укажите здесь ваш реальный рабочий e-mail
        $to = '01lain03@gmail.com';

        // Дополнительные заголовки с указанием отправителя и кодировки UTF-8
        $headers = [
            'From' => 'admin@center.ogu',
            'Reply-To' => 'admin@center.ogu',
            'Content-Type' => 'text/plain; charset=UTF-8',
        ];

        if (mail($to, $subject, $body, $headers)) {
            $resultMessage = '<p style="color: green;"><strong>Письмо успешно отправлено!</strong></p>';
        } else {
            $resultMessage = '<p style="color: red;"><strong>Ошибка при отправке письма.</strong></p>';
        }
    } else {
        $resultMessage = '<p style="color: red;"><strong>Заполните тему и текст сообщения.</strong></p>';
    }
}
?>
<!-- Область основного контента -->
<h3>Адрес</h3>
<address>123456 Москва, Малый Американский переулок 21</address>
<h3>Задайте вопрос</h3>
<?= $resultMessage ?>
<form action="<?= $_SERVER['REQUEST_URI'] ?>" method="post">
  <label>Тема письма: </label>
  <br>
  <input name="subject" type="text" size="50">
  <br>
  <label>Содержание: </label>
  <br>
  <textarea name="body" cols="50" rows="10"></textarea>
  <br>
  <br>
  <input type="submit" value="Отправить">
</form>
<!-- Область основного контента -->
