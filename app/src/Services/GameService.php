<?php

namespace App\Services;

use App\Repositories\GameRepository;
use App\Repositories\IGameRepository;

class GameService implements IGameService
{
	private IGameRepository $gameRepository;

	public function __construct()
	{
		$this->gameRepository = new GameRepository();
	}

	public function start(int $userId, int $targetId): void
	{
		if ($this->gameRepository->find($userId, $targetId) === null) {
			$this->gameRepository->create($userId, $targetId);
		}
	}
}
