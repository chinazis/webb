<?php
declare(strict_types=1);

require_once __DIR__ . '/config-sample.php';

// Подключение к базе данных
$link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if (!$link) {
    die('Ошибка подключения к базе данных: ' . mysqli_connect_error());
}

mysqli_set_charset($link, DB_CHARSET);

// ЗАДАНИЕ 1. Добавление записи
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['name'], $_POST['email'], $_POST['msg'])) {

    $name = trim((string)$_POST['name']);
    $email = trim((string)$_POST['email']);
    $msg = trim((string)$_POST['msg']);

    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $msg = htmlspecialchars($msg, ENT_QUOTES, 'UTF-8');

    $name = mysqli_real_escape_string($link, $name);
    $email = mysqli_real_escape_string($link, $email);
    $msg = mysqli_real_escape_string($link, $msg);

    if ($name !== '' && $email !== '' && $msg !== '') {
        $query = "INSERT INTO msgs (name, email, msg)
                  VALUES ('$name', '$email', '$msg')";

        mysqli_query($link, $query);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// ЗАДАНИЕ 3. Удаление записи
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['del'])) {

    $id = (int)$_GET['del'];

    if ($id > 0) {
        $query = "DELETE FROM msgs WHERE id = $id";
        mysqli_query($link, $query);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// ЗАДАНИЕ 2. Получение записей
$query = "SELECT * FROM msgs ORDER BY id DESC";
$result = mysqli_query($link, $query);

mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">

    Ваше имя:<br>
    <input type="text" name="name" required><br>

    Ваш E-mail:<br>
    <input type="email" name="email" required><br>

    Сообщение:<br>
    <textarea name="msg" cols="50" rows="5" required></textarea><br>

    <br>
    <input type="submit" value="Добавить!">

</form>

<?php
echo '<p>Записей в гостевой книге: ' . mysqli_num_rows($result) . '</p>';

while ($row = mysqli_fetch_assoc($result)) {
    echo '<hr>';

    echo '<p><b>Имя:</b> ' . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8', false) . '</p>';
    echo '<p><b>E-mail:</b> ' . htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8', false) . '</p>';
    echo '<p><b>Сообщение:</b><br>' . nl2br(htmlspecialchars($row['msg'], ENT_QUOTES, 'UTF-8', false)) . '</p>';

    echo '<a href="?del=' . (int)$row['id'] . '" onclick="return confirm(\'Удалить запись?\')">Удалить</a>';
}
?>

</body>
</html>