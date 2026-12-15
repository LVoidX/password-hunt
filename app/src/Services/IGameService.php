<?php

namespace App\Services;

interface IGameService
{
	public function start(int $userId, int $targetId): void;
}
