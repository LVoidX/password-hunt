<?php

namespace App\Models;

class Target
{
	public int $id;
	public string $name;
	public string $intro;
	public ?string $password_hash = null;
	public ?string $created_at = null;
}
