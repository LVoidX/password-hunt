<?php

namespace App\Services;

use App\Models\Target;
use App\Models\Post;

interface ITargetService
{
	/**
	 * @return Target[]
	 */
	public function getAll(): array;

	public function getById(int $id): ?Target;

	/**
	 * @return Post[]
	 */
	public function getPosts(int $targetId): array;
}
