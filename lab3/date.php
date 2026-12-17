<?php
$storageFile = __DIR__ . '/birthdays.json';

function loadBirthdays(string $file): array {
    if (!file_exists($file)) return [];
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function saveBirthdays(string $file, array $data): void {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$birthdays = loadBirthdays($storageFile);
$message = '';

// --- Сохранение ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    $name = trim($_POST['name'] ?? '');
    $date = $_POST['birthday'] ?? '';
    $time = $_POST['birthtime'] ?? '00:00';

    $dt = DateTime::createFromFormat('Y-m-d H:i', "$date $time");

    if ($name === '' || !$dt) {
        $message = '<span style="color:red">Заполните имя и корректную дату/время!</span>';
    } else {
        $birthdays[] = ['name' => $name, 'date' => $date, 'time' => $time];
        saveBirthdays($storageFile, $birthdays);
        $message = '<span style="color:green">Сохранено!</span>';
    }
}

// --- Удаление ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $idx = (int)($_POST['idx'] ?? -1);
    if (isset($birthdays[$idx])) {
        array_splice($birthdays, $idx, 1);
        saveBirthdays($storageFile, $birthdays);
        $message = '<span style="color:green">Удалено!</span>';
    }
}

// --- Ближайший день рождения с учётом времени ---
function nextBirthday(string $date, string $time): DateTime {
    $now = new DateTime();

    [$y, $m, $d] = explode('-', $date);
    [$h, $i]     = explode(':', $time);

    $next = new DateTime();
    $next->setDate((int)$now->format('Y'), (int)$m, (int)$d);
    $next->setTime((int)$h, (int)$i, 0);

    // 29 февраля в невисокосный год → 1 марта
    if ($m == 2 && $d == 29 && !$now->format('L')) {
        $next->setDate((int)$now->format('Y'), 3, 1);
    }

    if ($next < $now) {
        $next->modify('+1 year');
    }

    return $next;
}

// --- Разбор разницы на дни/часы/минуты/секунды ---
function countdown(DateTime $target): array {
    $now = new DateTime();

    if ($target <= $now) {
        return ['days' => 0, 'hours' => 0, 'minutes' => 0, 'seconds' => 0, 'today' => true];
    }

    $diff = $now->diff($target);

    return [
        'days'    => $diff->days,   // полное число дней
        'hours'   => $diff->h,
        'minutes' => $diff->i,
        'seconds' => $diff->s,
        'today'   => false,
    ];
}

// Если есть сохранённые записи — обновляем страницу раз в секунду (чтобы тикало)
if (!empty($birthdays)) {
    header('Refresh: 1');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Дни рождения</title>
</head>
<body>

<h2>Добавить день рождения</h2>

<form method="post">
    <input type="hidden" name="action" value="save">

    <label>Имя:</label>
    <input type="text" name="name" required placeholder="Например, Мама"><br><br>

    <label>Дата рождения:</label>
    <input type="date" name="birthday" required><br><br>

    <label>Время (для отсчёта):</label>
    <input type="time" name="birthtime" value="00:00" required><br><br>

    <button type="submit">Сохранить</button>
</form>

<p><?= $message ?></p>

<hr>

<h2>Сохранённые дни рождения</h2>

<?php if (empty($birthdays)): ?>
    <p>Пока ничего не сохранено.</p>
<?php else: ?>
    <?php foreach ($birthdays as $idx => $b):
        $next = nextBirthday($b['date'], $b['time']);
        $c = countdown($next);
        ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <strong><?= htmlspecialchars($b['name']) ?></strong>
            — <?= htmlspecialchars($b['date']) ?> в <?= htmlspecialchars($b['time']) ?>

            <div>
                <?php if ($c['today']): ?>
                    🎉 Сегодня день рождения!
                <?php else: ?>
                    Осталось:
                    <strong>
                        <?= $c['days'] ?> дн.
                        <?= $c['hours'] ?> ч.
                        <?= $c['minutes'] ?> мин.
                        <?= $c['seconds'] ?> сек.
                    </strong>
                <?php endif; ?>
            </div>

            <form method="post" style="display:inline">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="idx" value="<?= $idx ?>">
                <button type="submit">Удалить</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
