<?php

namespace App\Services;

use App\Models\Target;
use App\Repositories\ITargetRepository;
use App\Repositories\TargetRepository;

class TargetService implements ITargetService
{
	private ITargetRepository $targetRepository;

	public function __construct()
	{
		$this->targetRepository = new TargetRepository();
	}

	/**
	 * @return Target[]
	 */
	public function getAll(): array
	{
		return $this->targetRepository->getAll();
	}
}
