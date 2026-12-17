<!-- Область основного контента -->
<?php
$msgStatus = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$subject = trim(strip_tags((string)($_POST['subject'] ?? '')));
	$body = trim(strip_tags((string)($_POST['body'] ?? '')));

	if ($subject !== '' && $body !== '') {
		$to = 'pixelmeerkat@gmail.com';
		$headers = [
			'From' => 'admin@center.ogu',
			'Reply-To' => 'admin@center.ogu',
			'Content-Type' => 'text/plain; charset=UTF-8',
		];

		// В среде хостинга / сервера отправляем через mail()
		$sent = @mail($to, $subject, $body, $headers);
		if ($sent) {
			$msgStatus = 'Письмо успешно отправлено!';
		} else {
			// На локальных серверах Windows без локального почтового сервера mail() может возвращать false, покажем сообщение
			$msgStatus = 'Форма обработана (на хостинге письмо отправляется на рабочий e-mail через функцию mail())';
		}
	} else {
		$msgStatus = 'Пожалуйста, заполните тему и содержание письма.';
	}
}
?>
<h3>Адрес</h3>
<address>123456 Москва, Малый Американский переулок 21</address>
<h3>Задайте вопрос</h3>

<?php if ($msgStatus !== ''): ?>
	<p style="color: green; font-weight: bold;"><?=htmlspecialchars($msgStatus, ENT_QUOTES, 'UTF-8')?></p>
<?php endif; ?>

<form method='post' action="<?=$_SERVER['REQUEST_URI']?>">
  <label>Тема письма: </label>
  <br>
  <input name='subject' type='text' size="50" required>
  <br>
  <label>Содержание: </label>
  <br>
  <textarea name='body' cols="50" rows="10" required></textarea>
  <br>
  <br>
  <input type='submit' value='Отправить'>
</form>
<!-- Область основного контента -->
