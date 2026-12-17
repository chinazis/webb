<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Цикл while</title>
</head>
<body>
    <h1>Цикл while</h1>

    <?php
    $var = 'ПРИВЕТ';
    $letters = preg_split('//u', $var, -1, PREG_SPLIT_NO_EMPTY);

    $i = 0;

    while ($i < count($letters)) {
        echo $letters[$i] . '<br>';
        $i++;
    }
    ?>
</body>
</html>