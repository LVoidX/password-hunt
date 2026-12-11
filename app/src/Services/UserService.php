<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\IUserRepository;
use App\Repositories\UserRepository;

class UserService implements IUserService
{
	private IUserRepository $userRepository;

	public function __construct()
	{
		$this->userRepository = new UserRepository();
	}

	public function register(string $username, string $email, string $password): array
	{
		$username = trim($username);
		$email = trim($email);
		$errors = [];
		$usernameLength = preg_match_all('/./us', $username);
		$passwordLength = preg_match_all('/./us', $password);

		if ($usernameLength === false || $usernameLength < 3 || $usernameLength > 50) {
			$errors[] = 'Username must be between 3 and 50 characters.';
		}

		if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
			$errors[] = 'Please enter a valid email address.';
		}

		if ($passwordLength === false || $passwordLength < 8) {
			$errors[] = 'Password must be at least 8 characters.';
		}

		if ($this->userRepository->findByUsername($username) !== null) {
			$errors[] = 'Username is already taken.';
		}

		if ($this->userRepository->findByEmail($email) !== null) {
			$errors[] = 'Email is already taken.';
		}

		if ($errors === []) {
			$user = new User();
			$user->username = $username;
			$user->email = $email;
			$user->password_hash = password_hash($password, PASSWORD_DEFAULT);

			$this->userRepository->create($user);
		}

		return $errors;
	}

	public function login(string $email, string $password): ?User
	{
		$user = $this->userRepository->findByEmail($email);

		if ($user === null || !password_verify($password, $user->password_hash)) {
			return null;
		}

		return $user;
	}
}
