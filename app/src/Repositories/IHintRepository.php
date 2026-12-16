<?php

namespace App\Repositories;

interface IHintRepository
{
	public function getByPosition(int $targetId, int $position): ?string;
}
