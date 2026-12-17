<?php
declare(strict_types=1);

/**
 * Безопасно преобразует значение константы в строку (включая NAN в PHP 8.5+).
 *
 * @param mixed $value Значение константы
 * @return string Строковое представление значения
 */
function formatConstantValue(mixed $value): string
{
	if (is_float($value) && is_nan($value)) {
		return 'NAN';
	}
	if (is_float($value) && is_infinite($value)) {
		return $value > 0 ? 'INF' : '-INF';
	}
	return var_export($value, true);
}

$constantsByCategory = get_defined_constants(true);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Константы PHP</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>
	<h1>Константы PHP</h1>
<?php foreach ($constantsByCategory as $category => $constants): ?>
	<h2><?=htmlspecialchars((string) $category, ENT_QUOTES, 'UTF-8')?></h2>
	<pre><?php
	foreach ($constants as $constName => $constValue) {
		echo htmlspecialchars((string) $constName, ENT_QUOTES, 'UTF-8')
			. ' = '
			. htmlspecialchars(formatConstantValue($constValue), ENT_QUOTES, 'UTF-8')
			. "\n";
	}
	?></pre>
<?php endforeach; ?>
</body>
</html>
