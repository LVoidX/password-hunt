<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class DropTicketsTable extends AbstractMigration
{
    public function up(): void
    {
        $this->table("tickets")->drop()->save();
    }

    public function down(): void
    {
        $this->table("tickets")
            ->addColumn("user_id", "integer", ["signed" => false, "null" => false])
            ->addColumn("event_id", "integer", ["signed" => false, "null" => false])
            ->addColumn("booked_at", "datetime", ["default" => "CURRENT_TIMESTAMP", "null" => false])
            ->addForeignKey("user_id", "users", "id", ["delete" => "CASCADE"])
            ->addForeignKey("event_id", "events", "id", ["delete" => "CASCADE"])
            ->addIndex(["user_id", "event_id"], ["unique" => true])
            ->create();
    }
}
