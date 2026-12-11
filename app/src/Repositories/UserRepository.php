<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends Repository implements IUserRepository
{
	public function findByEmail(string $email): ?User
	{
		$statement = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
		$statement->execute([$email]);
		$statement->setFetchMode(\PDO::FETCH_CLASS, User::class);
		$user = $statement->fetch();

		return $user === false ? null : $user;
	}

	public function findByUsername(string $username): ?User
	{
		$statement = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
		$statement->execute([$username]);
		$statement->setFetchMode(\PDO::FETCH_CLASS, User::class);
		$user = $statement->fetch();

		return $user === false ? null : $user;
	}

	public function create(User $user): void
	{
		$statement = $this->pdo->prepare(
			"INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)"
		);
		$statement->execute([$user->username, $user->email, $user->password_hash]);
	}
}
