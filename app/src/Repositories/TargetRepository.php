<?php

namespace App\Repositories;

use App\Models\Target;

class TargetRepository extends Repository implements ITargetRepository
{
	/**
	 * @return Target[]
	 */
	public function getAll(): array
	{
		$statement = $this->pdo->query("SELECT id, name, intro FROM targets");
		$statement->setFetchMode(\PDO::FETCH_CLASS, Target::class);

		return $statement->fetchAll();
	}

	public function getById(int $id): ?Target
	{
		$statement = $this->pdo->prepare("SELECT id, name, intro FROM targets WHERE id = ?");
		$statement->execute([$id]);
		$statement->setFetchMode(\PDO::FETCH_CLASS, Target::class);
		$target = $statement->fetch();

		return $target === false ? null : $target;
	}
}
