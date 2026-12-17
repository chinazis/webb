<?php
declare(strict_types=1);

$dir = __DIR__;
$files = scandir($dir);
$images = [];

if ($files !== false) {
	foreach ($files as $file) {
		if ($file === '.' || $file === '..' || $file === 'index.php' || $file === '.htaccess') {
			continue;
		}
		$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
		if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
			$images[] = $file;
		}
	}
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Галерея изображений</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			margin: 20px;
			background-color: #fff0f5;
		}
		h1 {
			color: #333;
		}
		.gallery {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
			gap: 20px;
			margin-top: 20px;
		}
		.gallery-item {
			background: #fff;
			border-radius: 8px;
			padding: 10px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
			text-align: center;
			transition: transform 0.2s;
		}
		.gallery-item:hover {
			transform: translateY(-4px);
		}
		.gallery-item img {
			max-width: 100%;
			height: 180px;
			object-fit: cover;
			border-radius: 6px;
		}
		.filename {
			margin-top: 8px;
			font-size: 13px;
			color: #666;
			word-break: break-all;
		}
		.back-link {
			margin-top: 20px;
			display: inline-block;
		}
	</style>
</head>
<body>
	<h1>Галерея загруженных изображений</h1>
	<p>Всего изображений: <?=count($images)?></p>

	<?php if (empty($images)): ?>
		<p>В каталоге пока нет изображений. Загрузите через <a href="../upload.php">форму загрузки</a>.</p>
	<?php else: ?>
		<div class="gallery">
			<?php foreach ($images as $img): ?>
				<div class="gallery-item">
					<a href="<?=htmlspecialchars($img, ENT_QUOTES, 'UTF-8')?>" target="_blank">
						<img src="<?=htmlspecialchars($img, ENT_QUOTES, 'UTF-8')?>" alt="<?=htmlspecialchars($img, ENT_QUOTES, 'UTF-8')?>">
					</a>
					<div class="filename"><?=htmlspecialchars($img, ENT_QUOTES, 'UTF-8')?></div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<p class="back-link"><a href="../upload.php">&larr; Вернуться к загрузке</a> | <a href="../file.php">Гостевая книга</a></p>
</body>
</html>

