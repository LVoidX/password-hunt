<?php

namespace App\Services;

use App\Models\Target;
use App\Models\Post;
use App\Repositories\IPostRepository;
use App\Repositories\PostRepository;
use App\Repositories\ITargetRepository;
use App\Repositories\TargetRepository;

class TargetService implements ITargetService
{
	private ITargetRepository $targetRepository;
	private IPostRepository $postRepository;

	public function __construct()
	{
		$this->targetRepository = new TargetRepository();
		$this->postRepository = new PostRepository();
	}

	/**
	 * @return Target[]
	 */
	public function getAll(): array
	{
		return $this->targetRepository->getAll();
	}

	public function getById(int $id): ?Target
	{
		return $this->targetRepository->getById($id);
	}

	/**
	 * @return Post[]
	 */
	public function getPosts(int $targetId): array
	{
		return $this->postRepository->getByTargetId($targetId);
	}
}
