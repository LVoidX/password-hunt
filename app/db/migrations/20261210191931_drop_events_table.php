<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class DropEventsTable extends AbstractMigration
{
    public function up(): void
    {
        $this->table("events")->drop()->save();
    }

    public function down(): void
    {
        $this->table("events")
            ->addColumn("title", "string", ["limit" => 150, "null" => false])
            ->addColumn("description", "text", ["null" => false])
            ->addColumn("location", "string", ["limit" => 150, "null" => false])
            ->addColumn("start_time", "datetime", ["null" => false])
            ->addColumn("end_time", "datetime", ["null" => false])
            ->addColumn("capacity", "integer", ["null" => false])
            ->addColumn("created_at", "datetime", ["default" => "CURRENT_TIMESTAMP", "null" => false])
            ->addIndex(["start_time"])
            ->create();
    }
}
