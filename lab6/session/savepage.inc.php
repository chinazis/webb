<?php
declare(strict_types=1);

// Код для всех страниц - сохранение информации о посещенных страницах
/*
ЗАДАНИЕ 1
- Создайте в сессии массив для хранения всех посещенных страниц
  и сохраните в качестве его очередного элемента путь к текущей странице.
*/
if (!isset($_SESSION['visited_pages']) || !is_array($_SESSION['visited_pages'])) {
	$_SESSION['visited_pages'] = [];
}

$_SESSION['visited_pages'][] = $_SERVER['PHP_SELF'];
