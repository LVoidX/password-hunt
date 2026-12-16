<?php

namespace App\Repositories;

use App\Models\Game;

interface IGameRepository
{
	public function find(int $userId, int $targetId): ?Game;

	public function create(int $userId, int $targetId): void;

	public function finish(int $userId, int $targetId): void;

	public function addHint(int $userId, int $targetId): void;
}
