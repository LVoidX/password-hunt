<?php

namespace App\Controllers;

use App\Services\ITargetService;
use App\Services\TargetService;

class TargetController
{
	private ITargetService $targetService;

	public function __construct()
	{
		$this->targetService = new TargetService();
	}

	public function index(): void
	{
		if (!isset($_SESSION['user_id'])) {
			header('Location: /login');
			exit;
		}

		$targets = $this->targetService->getAll();

		require __DIR__ . '/../Views/targets/index.php';
	}
}
