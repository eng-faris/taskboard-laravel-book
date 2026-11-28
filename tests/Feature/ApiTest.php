<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_token_is_issued_for_valid_credentials(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/tokens', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'phpunit',
        ])->assertCreated()->assertJsonStructure(['token']);
    }

    public function test_token_is_refused_for_bad_password(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/tokens', [
            'email' => $user->email,
            'password' => 'nope',
            'device_name' => 'phpunit',
        ])->assertUnprocessable();
    }

    public function test_api_requires_authentication(): void
    {
        $project = Project::factory()->create();

        $this->getJson("/api/projects/{$project->id}/tasks")->assertUnauthorized();
    }

    public function test_owner_can_list_and_create_tasks(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user, 'owner')->create();
        Sanctum::actingAs($user, ['tasks:read', 'tasks:write']);

        $this->postJson("/api/projects/{$project->id}/tasks", ['title' => 'Via API'])
            ->assertCreated()
            ->assertJsonPath('data.title', 'Via API');

        $this->getJson("/api/projects/{$project->id}/tasks")
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_read_only_token_cannot_write(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user, 'owner')->create();
        Sanctum::actingAs($user, ['tasks:read']);

        $this->postJson("/api/projects/{$project->id}/tasks", ['title' => 'Nope'])
            ->assertForbidden();
    }

    public function test_user_cannot_read_another_users_project_tasks(): void
    {
        $project = Project::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['tasks:read']);

        $this->getJson("/api/projects/{$project->id}/tasks")->assertNotFound();
    }

    public function test_a_foreign_project_and_a_missing_one_look_the_same(): void
    {
        $foreign = Project::factory()->create();
        Sanctum::actingAs(User::factory()->create(), ['tasks:read']);

        $foreignResponse = $this->getJson("/api/projects/{$foreign->id}/tasks");
        $missingResponse = $this->getJson('/api/projects/99999/tasks');

        $foreignResponse->assertNotFound();
        $missingResponse->assertNotFound();
        $this->assertSame($foreignResponse->json('message'), $missingResponse->json('message'));
    }
}
