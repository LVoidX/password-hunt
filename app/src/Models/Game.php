<?php

namespace App\Models;

class Game
{
	public int $id;
	public int $user_id;
	public int $target_id;
	public string $started_at;
	public ?string $finished_at = null;
	public int $hints_used;
}
