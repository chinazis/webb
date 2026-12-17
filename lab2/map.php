<?php
declare(strict_types=1);

/**
 * Применяет функцию к каждому элементу массива.
 *
 * @param array $array Исходный массив
 * @param callable $callback Функция обработки элемента
 * @return array Изменённый массив
 */
function map(array $array, callable $callback): array
{
    $result = [];

    foreach ($array as $key => $value) {
        $result[$key] = $callback($value);
    }

    return $result;
}

$numbers = [1, 2, 3, 4, 5];

$squared = map($numbers, fn($number) => $number ** 2);

print_r($squared);