<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreatePostsTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table("posts");

        $table
            ->addColumn("target_id", "integer", ["signed" => false, "null" => false])
            ->addColumn("platform", "enum", ["values" => ["fakebook", "onstogram"], "null" => false])
            ->addColumn("content", "text", ["null" => false])
            ->addColumn("posted_at", "datetime", ["null" => false])
            ->addForeignKey("target_id", "targets", "id", ["delete" => "CASCADE"])
            ->addIndex(["target_id"])
            ->create();
    }
}
