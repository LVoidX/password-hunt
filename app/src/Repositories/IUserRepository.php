<?php

namespace App\Repositories;

use App\Models\User;

interface IUserRepository
{
	public function findByEmail(string $email): ?User;

	public function findByUsername(string $username): ?User;

	public function create(User $user): void;
}
