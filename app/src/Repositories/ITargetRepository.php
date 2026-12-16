<?php

namespace App\Repositories;

use App\Models\Target;

interface ITargetRepository
{
	/**
	 * @return Target[]
	 */
	public function getAll(): array;

	public function getById(int $id): ?Target;

	public function getPasswordHash(int $id): ?string;
}
