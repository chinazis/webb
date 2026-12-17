<?php
declare(strict_types=1);

/**
 * Отрисовывает таблицу умножения
 *
 * @param int $cols Количество столбцов
 * @param int $rows Количество строк
 * @param string $color Цвет первой строки и первого столбца
 * @return int Число вызовов функции
 */
function getTable(int $cols = 10, int $rows = 10, string $color = '#ffff00'): int
{
	static $count = 0;
	$count++;

	echo "<table>\n";
	for ($r = 1; $r <= $rows; $r++) {
		echo "\t<tr>\n";
		for ($c = 1; $c <= $cols; $c++) {
			$val = $r * $c;
			if ($r === 1 || $c === 1) {
				echo "\t\t<th style='background-color: " . htmlspecialchars($color, ENT_QUOTES, 'UTF-8') . "; font-weight: bold;'>$val</th>\n";
			} else {
				echo "\t\t<td>$val</td>\n";
			}
		}
		echo "\t</tr>\n";
	}
	echo "</table>\n";

	return $count;
}

/**
 * Псевдоним для функции getTable
 *
 * @param int $cols Количество столбцов
 * @param int $rows Количество строк
 * @param string $color Цвет фона заголовков
 * @return int
 */
function drawTable(int $cols = 10, int $rows = 10, string $color = '#ffff00'): int
{
	return getTable($cols, $rows, $color);
}

/**
 * Отрисовывает навигационное меню
 *
 * @param array<int, array{link: string, href: string}> $menu
 * @param bool $vertical
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void
{
	$class = $vertical ? 'menu' : 'menu horizontal';
	echo "<ul class=\"$class\">\n";
	foreach ($menu as $item) {
		$link = htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8');
		$href = htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8');
		echo "\t<li><a href='$href'>$link</a></li>\n";
	}
	echo "</ul>\n";
}
