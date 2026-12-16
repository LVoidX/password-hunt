<?php

namespace App\Repositories;

class HintRepository extends Repository implements IHintRepository
{
	public function getByPosition(int $targetId, int $position): ?string
	{
		$statement = $this->pdo->prepare(
			"SELECT text FROM hints WHERE target_id = ? AND position = ?"
		);
		$statement->execute([$targetId, $position]);
		$text = $statement->fetchColumn();

		return $text === false ? null : $text;
	}
}
