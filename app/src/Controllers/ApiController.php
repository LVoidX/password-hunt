<?php

namespace App\Controllers;

use App\Services\IGameService;
use App\Services\ITargetService;
use App\Services\GameService;
use App\Services\TargetService;

class ApiController
{
	private IGameService $gameService;
	private ITargetService $targetService;

	public function __construct()
	{
		$this->gameService = new GameService();
		$this->targetService = new TargetService();
	}

	public function guess($vars = []): void
	{
		header('Content-Type: application/json');

		if (!isset($_SESSION['user_id'])) {
			$this->respond(['error' => 'Not logged in'], 401);
			return;
		}

		$targetId = (int) $vars['id'];

		if ($this->targetService->getById($targetId) === null) {
			$this->respond(['error' => 'Target not found'], 404);
			return;
		}

		$body = json_decode(file_get_contents('php://input'), true);

		if (
			json_last_error() !== JSON_ERROR_NONE
			|| !\is_array($body)
			|| !isset($body['guess'])
			|| !\is_string($body['guess'])
			|| trim($body['guess']) === ''
		) {
			$this->respond(['error' => 'Invalid JSON or empty guess'], 400);
			return;
		}

		$correct = $this->gameService->guess(
			(int) $_SESSION['user_id'],
			$targetId,
			$body['guess']
		);

		$this->respond(['correct' => $correct]);
	}

	public function hint($vars = []): void
	{
		header('Content-Type: application/json');

		if (!isset($_SESSION['user_id'])) {
			$this->respond(['error' => 'Not logged in'], 401);
			return;
		}

		$targetId = (int) $vars['id'];

		if ($this->targetService->getById($targetId) === null) {
			$this->respond(['error' => 'Target not found'], 404);
			return;
		}

		$this->respond([
			'hint' => $this->gameService->nextHint((int) $_SESSION['user_id'], $targetId),
		]);
	}

	private function respond(array $body, int $statusCode = 200): void
	{
		http_response_code($statusCode);
		echo json_encode($body);
	}
}
