<?php

namespace App\Controllers;

use App\Services\IGameService;
use App\Services\ITargetService;
use App\Services\GameService;
use App\Services\TargetService;

class TargetController
{
	private ITargetService $targetService;
	private IGameService $gameService;

	public function __construct()
	{
		$this->targetService = new TargetService();
		$this->gameService = new GameService();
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

	public function show($vars): void
	{
		if (!isset($_SESSION['user_id'])) {
			header('Location: /login');
			exit;
		}

		$id = (int) $vars['id'];
		$target = $this->targetService->getById($id);

		if ($target === null) {
			http_response_code(404);
			echo 'Target not found.';
			return;
		}

		$this->gameService->start((int) $_SESSION['user_id'], $id);
		$posts = $this->targetService->getPosts($id);

		require __DIR__ . '/../Views/targets/show.php';
	}
}
