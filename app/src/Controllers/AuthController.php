<?php

namespace App\Controllers;

use App\Services\IUserService;
use App\Services\UserService;

class AuthController
{
	private IUserService $userService;

	public function __construct()
	{
		$this->userService = new UserService();
	}

	public function showRegister()
	{
		$errors = [];
		require __DIR__ . '/../Views/auth/register.php';
	}

	public function register()
	{
		$errors = $this->userService->register(
			$_POST['username'] ?? '',
			$_POST['email'] ?? '',
			$_POST['password'] ?? ''
		);

		if ($errors !== []) {
			require __DIR__ . '/../Views/auth/register.php';
			return;
		}

		header('Location: /login');
		exit;
	}

	public function showLogin()
	{
		$errors = [];
		require __DIR__ . '/../Views/auth/login.php';
	}

	public function login()
	{
		$user = $this->userService->login(
			$_POST['email'] ?? '',
			$_POST['password'] ?? ''
		);

		if ($user === null) {
			$errors = ['Invalid email or password.'];
			require __DIR__ . '/../Views/auth/login.php';
			return;
		}

		session_regenerate_id(true);
		$_SESSION['user_id'] = $user->id;
		$_SESSION['role'] = $user->role;
		$_SESSION['username'] = $user->username;

		header('Location: /');
		exit;
	}

	public function logout()
	{
		$_SESSION = [];
		session_destroy();

		header('Location: /login');
		exit;
	}
}
