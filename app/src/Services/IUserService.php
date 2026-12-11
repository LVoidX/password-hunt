<?php

namespace App\Services;

use App\Models\User;

interface IUserService
{
	public function register(string $username, string $email, string $password): array;

	public function login(string $email, string $password): ?User;
}
