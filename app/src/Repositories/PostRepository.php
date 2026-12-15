<?php

namespace App\Repositories;

use App\Models\Post;

class PostRepository extends Repository implements IPostRepository
{
	/**
	 * @return Post[]
	 */
	public function getByTargetId(int $targetId): array
	{
		$statement = $this->pdo->prepare(
			"SELECT platform, posted_at, content FROM posts WHERE target_id = ? ORDER BY posted_at"
		);
		$statement->execute([$targetId]);
		$statement->setFetchMode(\PDO::FETCH_CLASS, Post::class);

		return $statement->fetchAll();
	}
}
