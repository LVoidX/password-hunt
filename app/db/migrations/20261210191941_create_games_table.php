<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateGamesTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table("games");

        $table
            ->addColumn("user_id", "integer", ["signed" => false, "null" => false])
            ->addColumn("target_id", "integer", ["signed" => false, "null" => false])
            ->addColumn("started_at", "datetime", ["default" => "CURRENT_TIMESTAMP", "null" => false])
            ->addColumn("finished_at", "datetime", ["null" => true])
            ->addColumn("hints_used", "integer", ["default" => 0, "null" => false])
            ->addForeignKey("user_id", "users", "id", ["delete" => "CASCADE"])
            ->addForeignKey("target_id", "targets", "id", ["delete" => "CASCADE"])
            ->addIndex(["user_id", "target_id"], ["unique" => true])
            ->addIndex(["target_id", "hints_used"])
            ->create();
    }
}
