<?php

namespace App\Services;

use App\Models\Target;

interface ITargetService
{
	/**
	 * @return Target[]
	 */
	public function getAll(): array;
}
