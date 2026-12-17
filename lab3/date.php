<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Присвойте переменной $now значение метки времени актуальной даты(сегодня)
- Присвойте переменной $birthday значение метки времени Вашего дня рождения
- Создайте переменную $hour
- С помощью функции getdate() присвойте переменной $hour текущий час
*/
$now = time();

// День рождения (15 сентября)
$currentYear = (int) date('Y', $now);
$birthdayThisYear = mktime(0, 0, 0, 5, 2, $currentYear);
if ($now > $birthdayThisYear) {
	$birthday = mktime(0, 0, 0, 5, 2, $currentYear + 1);
} else {
	$birthday = $birthdayThisYear;
}

$dateInfo = getdate($now);
$hour = $dateInfo['hours'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Использование функций даты и времени</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>
	<h1>Использование функций даты и времени</h1>
	<?php
	/*
	ЗАДАНИЕ 2
	- Используя управляющую конструкцию if – elseif - else присвойте 
	  переменной $welcome значение, изходя из следующих условий
	  если число в переменной $hour попадает в диапазон:
	  * от 0 до 6 - 'Доброй ночи'
	  * от 6 (включительно) до 12 - 'Доброе утро'
	  * от 12 (включительно) до 18 - 'Добрый день'
	  * от 18 (включительно) до 23 - 'Добрый вечер'
	  * Если число в переменной $hour не попадает ни в один из вышеперечисленных
	    диапазонов, то присвойте переменной $welcome значение 'Доброй ночи'
	- Выведите $welcome на отдельной строке
	- Установите локаль ru_RU.UTF-8
	- С помощью функции datefmt_format() на отдельной строке выведите 
	  текущую дату, месяц, год, день недели и время,
	  например, "Сегодня 1 сентября 2018 года, суббота 09:30:00" 
	- На отдельной строке выведите фразу "До моего дня рождения осталось "
	- Выведите количество дней, часов, минут и секунд оставшееся до Вашего дня рождения
	*/
	if ($hour >= 0 && $hour < 6) {
		$welcome = 'Доброй ночи';
	} elseif ($hour >= 6 && $hour < 12) {
		$welcome = 'Доброе утро';
	} elseif ($hour >= 12 && $hour < 18) {
		$welcome = 'Добрый день';
	} elseif ($hour >= 18 && $hour <= 23) {
		$welcome = 'Добрый вечер';
	} else {
		$welcome = 'Доброй ночи';
	}

	echo "<p><strong>$welcome</strong></p>\n";

	// Форматирование даты
	setlocale(LC_ALL, 'ru_RU.UTF-8', 'rus_RUS.UTF-8', 'Russian_Russia.65001');

	if (class_exists('IntlDateFormatter')) {
		$fmt = datefmt_create(
			'ru_RU',
			IntlDateFormatter::FULL,
			IntlDateFormatter::MEDIUM,
			date_default_timezone_get(),
			IntlDateFormatter::GREGORIAN,
			"d MMMM y 'года', EEEE HH:mm:ss"
		);
		$formattedDate = $fmt ? datefmt_format($fmt, $now) : date('d.m.Y H:i:s', $now);
	} else {
		$formattedDate = date('d.m.Y H:i:s', $now);
	}

	echo "<p>Сегодня $formattedDate</p>\n";

	// Подсчет времени до дня рождения
	$secondsLeft = $birthday - $now;
	$daysLeft = (int) floor($secondsLeft / 86400);
	$secondsLeft %= 86400;
	$hoursLeft = (int) floor($secondsLeft / 3600);
	$secondsLeft %= 3600;
	$minutesLeft = (int) floor($secondsLeft / 60);
	$secsLeft = (int) ($secondsLeft % 60);

	echo "<p>До моего дня рождения осталось:<br>\n";
	echo "$daysLeft дней, $hoursLeft часов, $minutesLeft минут, $secsLeft секунд.</p>\n";
	?>
</body>
</html>

