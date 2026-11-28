<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeding the fake-data generator makes names, e-mails and titles repeatable.
        fake()->seed(2026);

        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $members = User::factory(3)->create();
        $tags = Tag::factory(4)->create();

        // Every person owns one project; the admin owns the last one.
        foreach ($members->concat([$admin]) as $i => $owner) {
            $project = Project::factory()->for($owner, 'owner')->create();

            // Two top-level tasks, each with two subtasks (nested data).
            // Assignees and tags are picked by position, not at random.
            Task::factory(2)
                ->for($project)
                ->create(['assignee_id' => $members[$i % 3]->id])
                ->each(function (Task $parent, int $n) use ($project, $tags, $i) {
                    $parent->tags()->attach([
                        $tags[($i + $n) % 4]->id,
                        $tags[($i + $n + 1) % 4]->id,
                    ]);

                    Task::factory(2)
                        ->for($project)
                        ->create(['parent_id' => $parent->id]);
                });
        }
    }
}
