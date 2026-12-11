<?php

namespace App\Repositories;

class Repository
{
	protected \PDO $pdo;

	public function __construct()
	{
		$host = getenv('DB_HOST');
		$dbname = getenv('DB_NAME');
		$user = getenv('DB_USER');
		$password = getenv('DB_PASSWORD');

		$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

		$this->pdo = new \PDO($dsn, $user, $password);
	}
}
