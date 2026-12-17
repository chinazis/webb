<?php
declare(strict_types=1);

/*
ЗАДАНИЕ 1
- Создайте строковую переменную $login и присвойте ей значение ' User '
- Создайте строковую переменную $password и присвойте ей значение 'megaP@ssw0rd'
- Создайте строковую переменную $name и присвойте ей значение 'иван'
- Создайте строковую переменную $email и присвойте ей значение 'ivan@petrov.ru'
- Создайте строковую переменную $code и присвойте ей значение '<?=$login?>'
*/
$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'иван';
$email = 'ivan@petrov.ru';
$code = '<?=$login?>';

/**
 * Проверяет пароль на сложность:
 * содержит минимум одну заглавную латинскую букву,
 * одну строчную латинскую букву, одну цифру,
 * а длина составляет не менее 8 символов.
 *
 * @param string $password Проверяемый пароль
 * @return bool True, если пароль достаточно сложный, иначе false
 */
function checkPasswordStrength(string $password): bool
{
	if (strlen($password) < 8) {
		return false;
	}
	if (!preg_match('/[A-Z]/', $password)) {
		return false;
	}
	if (!preg_match('/[a-z]/', $password)) {
		return false;
	}
	if (!preg_match('/[0-9]/', $password)) {
		return false;
	}
	return true;
}
?>
<!doctype html>
<html lang="ru">
<head>
	<meta charset="utf-8">
	<title>Использование функций обработки строк</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>
	<h1>Использование функций обработки строк</h1>

	<?php
	/*
	ЗАДАНИЕ 2
	- Используя строковые функции, удалите пробельные символы в начале и конце переменной $login, а также сделайте все символы строчными (малыми)
	- Проверьте значение переменной $password на сложность: пароль должен содержать минимум одну заглавную латинскую букву, одну строчную и одну цифру, а длина должна быть не меньше 8 символов. Оформите полученный код в виде пользовательской функции.
	- Используя строковые функции, сделайте первый символ значения переменной $name прописной (большой)
	- Используя функцию фильтрации переменных проверьте корректность значения $email
	- Используя строковые функции выведите значение переменной $code в браузер в том же виде как она задана в коде
	*/

	// Логин
	$loginClean = strtolower(trim($login));
	echo "<p>Обработанный логин: <strong>$loginClean</strong></p>\n";

	// Проверка пароля
	$isStrong = checkPasswordStrength($password);
	echo "<p>Пароль: <code>$password</code> &mdash; " . ($isStrong ? 'Сложный (соответствует требованиям)' : 'Слабый') . "</p>\n";

	// Имя с заглавной буквы
	$nameCapitalized = mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
	echo "<p>Имя с прописной буквы: <strong>$nameCapitalized</strong></p>\n";

	// Фильтрация email
	$isEmailValid = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
	echo "<p>Email: <code>$email</code> &mdash; " . ($isEmailValid ? 'Корректный' : 'Некорректный') . "</p>\n";

	// Вывод $code как в коде
	echo '<p>Код: <code>' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . "</code></p>\n";
	?>
</body>
</html>

