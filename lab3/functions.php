<?php
declare(strict_types=1);

$extensions = get_loaded_extensions();
$totalFuncs = 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Функции PHP</title>
	<style>
		body {
			background-color: #fff0f5;
		}
	</style>
</head>
<body>
	<h1>Загруженные модули и их функции</h1>
<?php foreach ($extensions as $ext): ?>
	<h2><?=htmlspecialchars($ext, ENT_QUOTES, 'UTF-8')?></h2>
	<pre><?php
	$funcs = get_extension_funcs($ext);
	if ($funcs !== false) {
		echo htmlspecialchars(print_r($funcs, true), ENT_QUOTES, 'UTF-8');
		$totalFuncs += count($funcs);
	} else {
		echo "Функции отсутствуют\n";
	}
	?></pre>
<?php endforeach; ?>
	<p><strong>Всего <?=$totalFuncs?> функций.</strong></p>
</body>
</html>
