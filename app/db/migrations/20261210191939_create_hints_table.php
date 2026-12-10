<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateHintsTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table("hints");

        $table
            ->addColumn("target_id", "integer", ["signed" => false, "null" => false])
            ->addColumn("position", "integer", ["null" => false])
            ->addColumn("text", "string", ["limit" => 255, "null" => false])
            ->addForeignKey("target_id", "targets", "id", ["delete" => "CASCADE"])
            ->addIndex(["target_id", "position"], ["unique" => true])
            ->create();
    }
}
