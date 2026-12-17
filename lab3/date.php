<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>До дня рождения</title>
</head>
<body>

<h2>Сколько осталось до дня рождения?</h2>

<form method="post">
    <label>Введите дату рождения:</label>
    <input type="date" name="birthday" required>
    <button type="submit">Рассчитать</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['birthday'])) {
    $birthday = $_POST['birthday'];
    $date = DateTime::createFromFormat('Y-m-d', $birthday);

    if (!$date) {
        echo "<p style='color:red'>Некорректная дата!</p>";
    } else {
        $now = new DateTime();           // текущий момент (с часами/минутами/секундами)
        $year = (int)$now->format('Y');

        // Ближайший день рождения в этом году (время 00:00:00)
        $next = new DateTime();
        $next->setDate($year, (int)$date->format('m'), (int)$date->format('d'));
        $next->setTime(0, 0, 0);

        // Если уже прошёл — переносим на следующий год
        if ($next < $now) {
            $next->modify('+1 year');
        }

        $diff = $now->diff($next);

        echo "<p>До дня рождения осталось:</p>";
        echo "<p><strong>{$diff->days} дн. {$diff->h} ч. {$diff->i} мин. {$diff->s} сек.</strong></p>";
    }
}
?>

</body>
</html>
