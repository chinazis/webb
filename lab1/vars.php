<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Создайте переменную $name и присвойте ей значение содержащее Ваше имя, например 'Иван'(обязательно в одинарных кавычках!).
- Создайте переменную $age и присвойте ей значение содержащее Ваш возраст, например 20.
*/
$name = 'Иван';
$age = 20;

$greeting = "Меня звать: $name";
$ageText = "Мне $age лет ";
$nameType = 'Тип переменной $name: ' . gettype($name);
$ageType = 'Тип переменной $age: ' . gettype($age);

unset($name, $age);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Переменные и вывод</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>
	<h1>Переменные и вывод</h1>
	<p><?php echo $greeting; ?></p>
	<p><?php echo $ageText; ?></p>
	<p><?php echo $nameType; ?></p>
	<p><?php echo $ageType; ?></p>
</body>
</html>
