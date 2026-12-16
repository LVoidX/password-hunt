<?php

namespace App\Services;

use App\Repositories\GameRepository;
use App\Repositories\IGameRepository;
use App\Repositories\HintRepository;
use App\Repositories\IHintRepository;
use App\Repositories\ITargetRepository;
use App\Repositories\TargetRepository;

class GameService implements IGameService
{
	private IGameRepository $gameRepository;
	private ITargetRepository $targetRepository;
	private IHintRepository $hintRepository;

	public function __construct()
	{
		$this->gameRepository = new GameRepository();
		$this->targetRepository = new TargetRepository();
		$this->hintRepository = new HintRepository();
	}

	public function start(int $userId, int $targetId): void
	{
		if ($this->gameRepository->find($userId, $targetId) === null) {
			$this->gameRepository->create($userId, $targetId);
		}
	}

	public function guess(int $userId, int $targetId, string $guess): bool
	{
		$passwordHash = $this->targetRepository->getPasswordHash($targetId);

		if ($passwordHash === null || !password_verify($guess, $passwordHash)) {
			return false;
		}

		$this->gameRepository->finish($userId, $targetId);
		return true;
	}

	public function nextHint(int $userId, int $targetId): ?string
	{
		$game = $this->gameRepository->find($userId, $targetId);

		if ($game === null) {
			return null;
		}

		$hint = $this->hintRepository->getByPosition($targetId, $game->hints_used + 1);

		if ($hint === null) {
			return null;
		}

		$this->gameRepository->addHint($userId, $targetId);
		return $hint;
	}
}
