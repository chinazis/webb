<?php
declare(strict_types=1);

// Код для всех страниц - вывод информации о посещенных страницах
/*
ЗАДАНИЕ 2
- В случае сохранения данных в массив, проверьте, существует ли он в сессии
- Выводите в цикле список всех посещённых пользователем страниц
*/
?>
<h2>Список посещённых страниц:</h2>
<?php
if (!empty($_SESSION['visited_pages']) && is_array($_SESSION['visited_pages'])) {
	echo "<ol>\n";
	foreach ($_SESSION['visited_pages'] as $page) {
		echo "\t<li>" . htmlspecialchars($page, ENT_QUOTES, 'UTF-8') . "</li>\n";
	}
	echo "</ol>\n";
} else {
	echo "<p>Список пуст.</p>\n";
}
?>
