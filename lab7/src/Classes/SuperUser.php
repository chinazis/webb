<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс SuperUser представляет привилегированного пользователя с ролью
 */
class SuperUser extends User
{
	/**
	 * Роль суперпользователя
	 *
	 * @var string
	 */
	public string $role;

	/**
	 * Конструктор класса SuperUser
	 *
	 * @param string $name Имя пользователя
	 * @param string $login Логин пользователя
	 * @param string $password Пароль пользователя
	 * @param string $role Роль суперпользователя
	 */
	public function __construct(
		string $name,
		string $login,
		string $password,
		string $role
	) {
		parent::__construct($name, $login, $password);
		$this->role = $role;
	}

	/**
	 * Выводит расширенную информацию о суперпользователе, включая роль
	 *
	 * @return void
	 */
	public function showInfo(): void
	{
		echo "<p>Имя: <strong>{$this->name}</strong>, Логин: <strong>{$this->login}</strong>, Роль: <strong>{$this->role}</strong></p>\n";
	}
}

