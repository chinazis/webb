<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Инициализируйте переменную для подсчета количества посещений
- Если соответствующие данные передавались через куки
  сохраняйте их в эту переменную 
- Нарастите счетчик посещений
- Инициализируйте переменную для хранения значения последнего посещения страницы
- Если соответствующие данные передавались из куки, отфильтруйте их и сохраните в эту переменную.
  Для фильтрации используйте функции trim(), htmlspecialchars()
- С помощью функции setcookie() установите соответствующие куки.  Задайте время хранения куки 1 сутки. 
  Для задания времени последнего посещения страницы используйте функцию date()
*/
$visitCount = 0;
if (isset($_COOKIE['visit_count'])) {
	$visitCount = (int)$_COOKIE['visit_count'];
}
$visitCount++;

$lastVisit = '';
if (isset($_COOKIE['last_visit'])) {
	$lastVisit = htmlspecialchars(trim((string)$_COOKIE['last_visit']), ENT_QUOTES, 'UTF-8');
}

$currentVisitDate = date('d-m-Y H:i:s');
setcookie('visit_count', (string)$visitCount, time() + 86400, '/');
setcookie('last_visit', $currentVisitDate, time() + 86400, '/');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>

<h1>Последний визит</h1>

<?php
/*
ЗАДАНИЕ 2
- Выводите информацию о количестве посещений и дате последнего посещения
*/
if ($visitCount === 1) {
	echo "<h2>Добро пожаловать!</h2>\n";
} else {
	echo "<p>Вы зашли на страницу <strong>$visitCount</strong> раз(а).</p>\n";
	if ($lastVisit !== '') {
		echo "<p>Последнее посещение: <strong>$lastVisit</strong></p>\n";
	}
}
?>

<p><a href="<?=$_SERVER['PHP_SELF']?>">Обновить страницу</a></p>

</body>
</html>

