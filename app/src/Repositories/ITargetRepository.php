<?php

namespace App\Repositories;

use App\Models\Target;

interface ITargetRepository
{
	/**
	 * @return Target[]
	 */
	public function getAll(): array;
}
