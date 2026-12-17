<?php
declare(strict_types=1);

/**
 * Меняет местами значения двух переменных.
 *
 * @param mixed $a Первая переменная
 * @param mixed $b Вторая переменная
 * @return void
 */
$swap = function (&$a, &$b): void {
    $temp = $a;
    $a = $b;
    $b = $temp;
};

$a = 5;
$b = 8;

$swap($a, $b);

echo "a = $a<br>";
echo "b = $b<br>";

var_dump(5 === $b);
var_dump(8 === $a);