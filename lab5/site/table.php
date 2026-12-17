<!-- Область основного контента -->
<?php
$cols = 10;
$rows = 10;
$color = '#ffff00';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$cols = abs((int) ($_POST['cols'] ?? 0));
	$rows = abs((int) ($_POST['rows'] ?? 0));
	$color = trim(strip_tags((string) ($_POST['color'] ?? '')));
}
$cols = ($cols) ? $cols : 10;
$rows = ($rows) ? $rows : 10;
$color = ($color) ? $color : '#ffff00';
?>
<form action="<?=$_SERVER['REQUEST_URI']?>" method="POST">
  <label>Количество колонок: </label>
  <br>
  <input name='cols' type='text' value='<?=htmlspecialchars((string)$cols, ENT_QUOTES, 'UTF-8')?>'>
  <br>
  <label>Количество строк: </label>
  <br>
  <input name='rows' type='text' value='<?=htmlspecialchars((string)$rows, ENT_QUOTES, 'UTF-8')?>'>
  <br>
  <label>Цвет: </label>
  <br>
  <input name='color' type='color' value='<?=htmlspecialchars($color, ENT_QUOTES, 'UTF-8')?>' list="listColors">
  <datalist id="listColors">
    <option>#ffff00</option>
    <option>#ff0000</option>
    <option>#00ff00</option>
    <option>#0000ff</option>
  </datalist>
  <br>
  <br>
  <input type='submit' value='Создать'>
</form>
<br>
<!-- Таблица -->
<?php drawTable($cols, $rows, $color); ?>
<!-- Таблица -->
<!-- Область основного контента -->
