<?php

namespace App\Repositories;

use App\Models\Game;

class GameRepository extends Repository implements IGameRepository
{
	public function find(int $userId, int $targetId): ?Game
	{
		$statement = $this->pdo->prepare(
			"SELECT id, user_id, target_id, started_at, finished_at, hints_used FROM games WHERE user_id = ? AND target_id = ?"
		);
		$statement->execute([$userId, $targetId]);
		$statement->setFetchMode(\PDO::FETCH_CLASS, Game::class);
		$game = $statement->fetch();

		return $game === false ? null : $game;
	}

	public function create(int $userId, int $targetId): void
	{
		$statement = $this->pdo->prepare("INSERT INTO games (user_id, target_id) VALUES (?, ?)");
		$statement->execute([$userId, $targetId]);
	}

	public function finish(int $userId, int $targetId): void
	{
		$statement = $this->pdo->prepare(
			"UPDATE games SET finished_at = NOW() WHERE user_id = ? AND target_id = ? AND finished_at IS NULL"
		);
		$statement->execute([$userId, $targetId]);
	}

	public function addHint(int $userId, int $targetId): void
	{
		$statement = $this->pdo->prepare(
			"UPDATE games SET hints_used = hints_used + 1 WHERE user_id = ? AND target_id = ?"
		);
		$statement->execute([$userId, $targetId]);
	}
}
