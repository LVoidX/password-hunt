<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class PasswordHuntSeeder extends AbstractSeed
{
    public function run(): void
    {
        $this->execute("DELETE FROM targets");

        $targets = [
            [
                "name" => "Maya Chen",
                "intro" => "Maya shares snapshots from her life as a wildlife photographer.",
                "password" => "Bobby2009",
                "posts" => [
                    ["platform" => "fakebook", "content" => "Bobby still thinks every tennis ball is meant just for him.", "posted_at" => "2026-01-08 10:15:00"],
                    ["platform" => "onstogram", "content" => "Throwback to bringing home our tiny golden retriever in 2009!", "posted_at" => "2026-01-12 16:40:00"],
                    ["platform" => "fakebook", "content" => "Seventeen years with my best furry friend. Happy gotcha day, Bobby!", "posted_at" => "2026-02-03 09:00:00"],
                ],
                "hints" => [
                    "My password is connected to someone I love.",
                    "Think about my four-legged companion.",
                    "Use my dog's name and the year he joined the family.",
                ],
            ],
            [
                "name" => "Jordan Lee",
                "intro" => "Jordan posts about weekend hikes and life with a very curious cat.",
                "password" => "Luna2016",
                "posts" => [
                    ["platform" => "onstogram", "content" => "Luna supervised the packing for our first move together.", "posted_at" => "2026-01-14 08:30:00"],
                    ["platform" => "fakebook", "content" => "Adopted this little moonbeam from the shelter in 2016.", "posted_at" => "2026-01-20 19:10:00"],
                    ["platform" => "onstogram", "content" => "Luna's favorite place is still curled up on my hiking backpack.", "posted_at" => "2026-02-05 13:25:00"],
                ],
                "hints" => [
                    "Look for a name that appears in my posts.",
                    "The name belongs to my cat.",
                    "Combine her name with the year I adopted her.",
                ],
            ],
        ];

        foreach ($targets as $target) {
            $this->table("targets")
                ->insert([
                    "name" => $target["name"],
                    "intro" => $target["intro"],
                    "password_hash" => password_hash($target["password"], PASSWORD_DEFAULT),
                ])
                ->saveData();

            $targetId = $this->getAdapter()->getConnection()->lastInsertId();

            $posts = [];
            foreach ($target["posts"] as $post) {
                $posts[] = [
                    "target_id" => $targetId,
                    "platform" => $post["platform"],
                    "content" => $post["content"],
                    "posted_at" => $post["posted_at"],
                ];
            }
            $this->table("posts")->insert($posts)->saveData();

            $hints = [];
            foreach ($target["hints"] as $index => $hint) {
                $hints[] = [
                    "target_id" => $targetId,
                    "position" => $index + 1,
                    "text" => $hint,
                ];
            }
            $this->table("hints")->insert($hints)->saveData();
        }
    }
}
