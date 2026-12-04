<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$cols = abs((int) ($_POST['cols'] ?? 0));
	$rows = abs((int) ($_POST['rows'] ?? 0));
	$color = trim(strip_tags($_POST['color'] ?? ''));
}
$cols = 10;
$rows = 10;
$color = '#ffff00';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$cols = abs((int) ($_POST['cols'] ?? 10));
	$rows = abs((int) ($_POST['rows'] ?? 10));
	$color = trim(strip_tags($_POST['color'] ?? '#ffff00'));
}
$cols = $cols ?: 10;
$rows = $rows ?: 10;
$color = $color ?: '#ffff00';
?>

<!-- Область основного контента -->
<form action="<?= $_SERVER['REQUEST_URI'] ?>" method="POST">
  <label>Количество колонок: </label>
  <br>
  <input name="cols" type="text" value="<?= $cols ?>">
  <br>
  <label>Количество строк: </label>
  <br>
  <input name="rows" type="text" value="<?= $rows ?>">
  <br>
  <label>Цвет: </label>
  <br>
  <input name="color" type="color" value="<?= htmlspecialchars($color) ?>" list="listColors">
  <datalist id="listColors">
    <option>#ff0000</option>
    <option>#00ff00</option>
    <option>#0000ff</option>
  </datalist>
  <br>
  <br>
  <input type="submit" value="Создать">
</form>
<br>
<!-- Таблица -->
<?php drawTable($cols, $rows, $color); ?>
<!-- Таблица -->
<!-- Область основного контента -->
