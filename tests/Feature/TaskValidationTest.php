<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TaskValidationTest extends TestCase
{
    use RefreshDatabase;

    public static function invalidTasks(): array
    {
        return [
            'title is required' => ['title', ['title' => '']],
            'title is at most 160 characters' => ['title', ['title' => str_repeat('a', 161)]],
            'status must be a known word' => ['status', ['title' => 'Ok', 'status' => 'weird']],
            'due date cannot be in the past' => ['due_date', ['title' => 'Ok', 'due_date' => '2000-01-01']],
            'assignee must exist' => ['assignee_id', ['title' => 'Ok', 'assignee_id' => 9999]],
        ];
    }

    #[DataProvider('invalidTasks')]
    public function test_invalid_input_is_rejected(string $field, array $payload): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();

        $this->actingAs($owner)
            ->post("/projects/{$project->id}/tasks", $payload)
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_valid_input_is_stored(): void
    {
        $owner = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();

        $this->actingAs($owner)
            ->post("/projects/{$project->id}/tasks", ['title' => 'Write copy', 'status' => 'doing'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tasks', ['title' => 'Write copy', 'status' => 'doing']);
    }
}
