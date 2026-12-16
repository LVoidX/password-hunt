<?php

namespace App\Services;

interface IGameService
{
	public function start(int $userId, int $targetId): void;

	public function guess(int $userId, int $targetId, string $guess): bool;

	public function nextHint(int $userId, int $targetId): ?string;
}
