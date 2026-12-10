<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateTargetsTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table("targets");

        $table
            ->addColumn("name", "string", ["limit" => 150, "null" => false])
            ->addColumn("intro", "text", ["null" => false])
            ->addColumn("password_hash", "string", ["limit" => 255, "null" => false])
            ->addColumn("created_at", "datetime", ["default" => "CURRENT_TIMESTAMP", "null" => false])
            ->create();
    }
}
