<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Загрузка файла на сервер</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>
  <h1>Загрузка файла на сервер</h1>
  <div>
   <?php
/*
ЗАДАНИЕ
- Проверьте, отправлялся ли файл на сервер
- В случае, если файл был отправлен, выведите: имя файла, размер, имя временного файла, тип, код ошибки
- Для проверки типа файла используйте функцию mime_content_type() из модуля Fileinfo
- Если загружен файл типа "image/jpeg", то с помощью функции move_uploaded_file() переместите его в каталог upload. В качестве имени файла используйте его SHA-256 хеш.
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
	$file = $_FILES['fupload'];
	$fileName = htmlspecialchars($file['name'], ENT_QUOTES, 'UTF-8');
	$fileSize = (int)$file['size'];
	$tmpName = $file['tmp_name'];
	$fileError = (int)$file['error'];

	echo "<h3>Информация о загруженном файле:</h3>\n";
	echo "<ul>\n";
	echo "<li>Имя файла: $fileName</li>\n";
	echo "<li>Размер: $fileSize байт</li>\n";
	echo "<li>Имя временного файла: " . htmlspecialchars($tmpName, ENT_QUOTES, 'UTF-8') . "</li>\n";
	echo "<li>Код ошибки: $fileError</li>\n";

	if ($fileError === UPLOAD_ERR_OK && is_uploaded_file($tmpName)) {
		$mimeType = mime_content_type($tmpName);
		echo "<li>MIME-тип: $mimeType</li>\n";
		echo "</ul>\n";

		if ($mimeType === 'image/jpeg') {
			$hash = hash_file('sha256', $tmpName);
			$destDir = __DIR__ . '/upload';
			if (!is_dir($destDir)) {
				mkdir($destDir, 0755, true);
			}
			$destPath = $destDir . '/' . $hash . '.jpg';

			if (move_uploaded_file($tmpName, $destPath)) {
				echo "<p style='color: green; font-weight: bold;'>Файл успешно сохранён как: $hash.jpg в каталоге upload/</p>\n";
			} else {
				echo "<p style='color: red;'>Ошибка при перемещении файла.</p>\n";
			}
		} else {
			echo "<p style='color: red;'>Ошибка: разрешена загрузка только файлов формата image/jpeg.</p>\n";
		}
	} else {
		echo "</ul>\n";
		if ($fileError !== UPLOAD_ERR_NO_FILE) {
			echo "<p style='color: red;'>Ошибка загрузки файла с кодом: $fileError.</p>\n";
		}
	}
}
   ?>
  </div>

  <form enctype="multipart/form-data" action="<?=htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8')?>" method="post">
    <p>
      <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
      <input type="file" name="fupload" accept="image/jpeg" required><br><br>
      <button type="submit">Загрузить</button>
    </p>
   </form>
   <p><a href="upload/index.php">Перейти в галерею загруженных изображений</a></p>
</body>
</html>

