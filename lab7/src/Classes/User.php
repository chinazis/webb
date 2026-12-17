<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс User представляет пользователя системы
 */
class User
{
	/**
	 * Конструктор класса User с продвижением параметров до свойств
	 *
	 * @param string $name Имя пользователя
	 * @param string $login Логин пользователя
	 * @param string $password Пароль пользователя
	 */
	public function __construct(
		public string $name,
		public string $login,
		private string $password
	) {
	}

	/**
	 * Выводит информацию о пользователе
	 *
	 * @return void
	 */
	public function showInfo(): void
	{
		echo "<p>Имя: <strong>{$this->name}</strong>, Логин: <strong>{$this->login}</strong></p>\n";
	}

	/**
	 * Деструктор класса User
	 */
	public function __destruct()
	{
		echo "<p>Пользователь <strong>{$this->login}</strong> удален</p>\n";
	}
}

