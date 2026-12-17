<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Установите константу для хранения имени файла
- Проверьте, отправлялась ли форма и корректно ли отправлены данные из формы
- В случае, если форма была отправлена, отфильтруйте полученные значения 
  с помощью функций trim(), strip_tags(), htmlspecialchars()
- Сформируйте строку для записи с файл
- Откройте соединение с файлом и запишите в него сформированную строку
- Используя функцию header() выполните перезапрос текущей страницы 
  (чтобы избавиться от данных, отправленных методом POST)
*/
const USERS_FILE = __DIR__ . '/db/users.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$fname = trim(strip_tags((string)($_POST['fname'] ?? '')));
	$lname = trim(strip_tags((string)($_POST['lname'] ?? '')));

	if ($fname !== '' && $lname !== '') {
		$fname = htmlspecialchars($fname, ENT_QUOTES, 'UTF-8');
		$lname = htmlspecialchars($lname, ENT_QUOTES, 'UTF-8');
		$line = "$fname $lname\n";

		$handle = fopen(USERS_FILE, 'ab');
		if ($handle !== false) {
			flock($handle, LOCK_EX);
			fwrite($handle, $line);
			flock($handle, LOCK_UN);
			fclose($handle);
		}
	}

	header('Location: ' . $_SERVER['PHP_SELF']);
	exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с файлами</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>

<h1>Заполните форму</h1>

<form method="post" action="<?=htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8')?>">
	<p>Имя: <input type="text" name="fname" required></p>
	<p>Фамилия: <input type="text" name="lname" required></p>
	<p><input type="submit" value="Отправить!"></p>
</form>

<h2>Список пользователей</h2>
<?php
/*
ЗАДАНИЕ 2
- Проверьте, существует ли файл с информацией о пользователях
- Если файл существует, получите все содержимое файла в виде массива строк 
  с помощью функции file()
- В цикле выведите все строки данного файла с порядковым номером строки
- После этого выведите размер файла в байтах.
*/
if (file_exists(USERS_FILE)) {
	$users = file(USERS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	if (!empty($users)) {
		echo "<ol>\n";
		foreach ($users as $user) {
			echo "\t<li>$user</li>\n";
		}
		echo "</ol>\n";
	} else {
		echo "<p>Файл пуст.</p>\n";
	}

	$fileSize = filesize(USERS_FILE);
	echo "<p>Размер файла: <strong>$fileSize</strong> байт.</p>\n";
} else {
	echo "<p>Файл с записями пока не создан.</p>\n";
}
?>

</body>
</html>

