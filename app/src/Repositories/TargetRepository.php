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
}
