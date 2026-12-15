<?php

namespace App\Repositories;

use App\Models\Post;

interface IPostRepository
{
	/**
	 * @return Post[]
	 */
	public function getByTargetId(int $targetId): array;
}
