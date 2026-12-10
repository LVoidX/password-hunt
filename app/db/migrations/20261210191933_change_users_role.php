<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class ChangeUsersRole extends AbstractMigration
{
    public function up(): void
    {
        $this->table("users")
            ->changeColumn("role", "enum", [
                "values" => ["visitor", "staff", "manager", "player", "admin"],
                "default" => "visitor",
                "null" => false,
            ])
            ->update();

        $this->execute("UPDATE users SET role = 'player'");

        $this->table("users")
            ->changeColumn("role", "enum", [
                "values" => ["player", "admin"],
                "default" => "player",
                "null" => false,
            ])
            ->update();
    }

    public function down(): void
    {
        $this->table("users")
            ->changeColumn("role", "enum", [
                "values" => ["visitor", "staff", "manager", "player", "admin"],
                "default" => "visitor",
                "null" => false,
            ])
            ->update();

        $this->execute("UPDATE users SET role = 'visitor'");

        $this->table("users")
            ->changeColumn("role", "enum", [
                "values" => ["visitor", "staff", "manager"],
                "default" => "visitor",
                "null" => false,
            ])
            ->update();
    }
}
