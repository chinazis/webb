<!-- Область основного контента -->
<?php
$num1 = '';
$num2 = '';
$operator = '+';
$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$rawNum1 = trim((string)($_POST['num1'] ?? ''));
	$rawNum2 = trim((string)($_POST['num2'] ?? ''));
	$rawOp = trim((string)($_POST['operator'] ?? '+'));

	if (is_numeric($rawNum1) && is_numeric($rawNum2)) {
		$num1 = (float)$rawNum1;
		$num2 = (float)$rawNum2;
		$operator = $rawOp;

		switch ($operator) {
			case '+':
				$result = $num1 + $num2;
				break;
			case '-':
				$result = $num1 - $num2;
				break;
			case '*':
				$result = $num1 * $num2;
				break;
			case '/':
				if ($num2 == 0) {
					$error = 'Ошибка: деление на ноль невозможно!';
				} else {
					$result = $num1 / $num2;
				}
				break;
			default:
				$error = 'Ошибка: неизвестный оператор!';
				break;
		}
	} else {
		$error = 'Ошибка: введены некорректные числа!';
	}
}
?>
<?php if ($error !== ''): ?>
	<p style="color: red; font-weight: bold;"><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></p>
<?php elseif ($result !== null): ?>
	<p style="color: green; font-weight: bold;">Результат: <?=htmlspecialchars((string)$result, ENT_QUOTES, 'UTF-8')?></p>
<?php endif; ?>

<form action="<?=$_SERVER['REQUEST_URI']?>" method="POST">
  <label>Число 1:</label>
  <br>
  <input name='num1' type='text' value='<?=htmlspecialchars((string)$num1, ENT_QUOTES, 'UTF-8')?>' required>
  <br>
  <label>Оператор: </label>
  <br>
  <select name='operator'>
    <option value='+' <?=$operator === '+' ? 'selected' : ''?>>+</option>
    <option value='-' <?=$operator === '-' ? 'selected' : ''?>>-</option>
    <option value='*' <?=$operator === '*' ? 'selected' : ''?>>*</option>
    <option value='/' <?=$operator === '/' ? 'selected' : ''?>>/</option>
  </select>
  <br>
  <label>Число 2: </label>
  <br>
  <input name='num2' type='text' value='<?=htmlspecialchars((string)$num2, ENT_QUOTES, 'UTF-8')?>' required>
  <br>
  <br>
  <input type='submit' value='Считать'>
</form>
<!-- Область основного контента -->
