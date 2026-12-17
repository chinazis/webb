<?php
declare(strict_types=1);

/**
 * Создаёт таблицу умножения.
 *
 * @param int $cols Количество столбцов
 * @param int $rows Количество строк
 * @param string $color Цвет заголовочных ячеек
 * @return int Количество вызовов функции
 */
function getTable(int $cols = 10, int $rows = 10, string $color = 'yellow'): int
{
    static $count = 0;
    $count++;

    echo '<table>';

    for ($i = 1; $i <= $rows; $i++) {
        echo '<tr>';

        for ($j = 1; $j <= $cols; $j++) {
            if ($i === 1 || $j === 1) {
                echo '<th style="background-color: ' . htmlspecialchars($color) . ';">' . ($i * $j) . '</th>';
            } else {
                echo '<td>' . ($i * $j) . '</td>';
            }
        }

        echo '</tr>';
    }

    echo '</table><br>';

    return $count;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Таблица умножения</title>
    <style>
        table {
            border: 2px solid black;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid black;
        }

        th {
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Таблица умножения</h1>

    <?php
    getTable(5, 6, '#dff0d8');
    getTable();
    getTable(8);
    $count = getTable(5, 5);

    echo 'Таблица была отрисована ' . $count . ' раза';
    ?>
</body>
</html>