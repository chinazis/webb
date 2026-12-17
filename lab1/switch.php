<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Создайте переменную $day и присвойте ей с помощью функции date('N') номер текущего дня недели.
*/
$day = (int) date('N');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Конструкция switch</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>
	<h1>Конструкция switch</h1>
	<?php
	/*
	ЗАДАНИЕ 2
	- С помощью конструкции switch выведите фразу 'Это рабочий день', если значение переменной $day попадает в диапазон чисел от 1 до 5 (включительно).
	- Выведите фразу 'Это выходной день', если значение переменной $day равно числам 6 или 7.
	- Выведите фразу 'Неизвестный день', если значение переменной $day не попадает в диапазон чисел от 1 до 7 (включительно).
	*/
	switch ($day) {
		case 1:
		case 2:
		case 3:
		case 4:
		case 5:
			echo 'Это рабочий день';
			break;
		case 6:
		case 7:
			echo 'Это выходной день';
			break;
		default:
			echo 'Неизвестный день';
			break;
	}
	?> 
</body>
</html>

