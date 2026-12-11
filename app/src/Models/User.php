<?php

namespace App\Models;

class User
{
	public int $id;
	public string $username;
	public string $email;
	public string $password_hash;
	public string $role;
	public string $created_at;
}
