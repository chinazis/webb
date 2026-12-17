<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Проверьте, была ли корректно отправлена форма
- Если она была отправлена, отфильтруйте полученные значения
- В зависимости от оператора производите различные математические действия
- В случае деления, проверьте, делитель на равенство с нулем (на ноль делить нельзя)
- Сохраните полученный результат вычисления в переменной
*/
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
					$error = 'Ошибка: деление на ноль!';
				} else {
					$result = $num1 / $num2;
				}
				break;
			default:
				$error = 'Ошибка: неизвестный оператор!';
				break;
		}
	} else {
		$error = 'Ошибка: переданы некорректные числа!';
	}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Калькулятор</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>

<h1>Калькулятор</h1>

<?php
/*
ЗАДАНИЕ 2
- Если результат существует, выведите его
*/
if ($error !== '') {
	echo '<p style="color: red; font-weight: bold;">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>';
} elseif ($result !== null) {
	echo '<p style="color: green; font-weight: bold;">Результат: ' . htmlspecialchars((string)$result, ENT_QUOTES, 'UTF-8') . '</p>';
}
?>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>" method="post">

<p><label for="num1">Число 1</label><br>
<input type="text" name="num1" id="num1" value="<?=htmlspecialchars((string)$num1, ENT_QUOTES, 'UTF-8')?>" required></p>

<p><label for="operator">Оператор</label><br>
<select name="operator" id="operator">
    <option value="+" <?=$operator === '+' ? 'selected' : ''?>>+</option>
    <option value="-" <?=$operator === '-' ? 'selected' : ''?>>-</option>
    <option value="*" <?=$operator === '*' ? 'selected' : ''?>>*</option>
    <option value="/" <?=$operator === '/' ? 'selected' : ''?>>/</option>
</select></p>

<p><label for="num2">Число 2</label><br>
<input type="text" name="num2" id="num2" value="<?=htmlspecialchars((string)$num2, ENT_QUOTES, 'UTF-8')?>" required></p>

<button type="submit">Считать!</button>

</form>

</body>
</html>

