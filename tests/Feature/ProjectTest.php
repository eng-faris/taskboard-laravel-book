<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_sees_only_their_projects(): void
    {
        $user = User::factory()->create();
        $mine = Project::factory()->for($user, 'owner')->create(['name' => 'Mine']);
        $theirs = Project::factory()->create(['name' => 'Theirs']);

        $this->actingAs($user)->get('/projects')
            ->assertOk()
            ->assertSee('Mine')
            ->assertDontSee('Theirs');
    }

    public function test_project_requires_a_name(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/projects', ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_user_can_create_project_and_task(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/projects', ['name' => 'Launch'])->assertRedirect();
        $project = Project::firstWhere('name', 'Launch');
        $this->assertSame($user->id, $project->user_id);

        $this->actingAs($user)->post("/projects/{$project->id}/tasks", ['title' => 'Write copy'])
            ->assertRedirect();
        $this->assertDatabaseHas('tasks', ['title' => 'Write copy', 'project_id' => $project->id]);
    }

    public function test_other_users_project_is_hidden(): void
    {
        $project = Project::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get("/projects/{$project->id}")
            ->assertNotFound();
    }

    public function test_admin_can_view_any_project_and_report(): void
    {
        $admin = User::factory()->admin()->create();
        $project = Project::factory()->create();

        $this->actingAs($admin)->get("/projects/{$project->id}")->assertOk();
        $this->actingAs($admin)->get('/admin/report')->assertOk();
    }

    public function test_member_cannot_open_admin_report(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/report')
            ->assertForbidden();
    }

    public function test_only_owner_can_delete_a_task(): void
    {
        $task = Task::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete("/tasks/{$task->id}")
            ->assertForbidden();

        $this->actingAs($task->project->owner)
            ->delete("/tasks/{$task->id}")
            ->assertRedirect();
        $this->assertModelMissing($task);
    }

    public function test_subtasks_are_nested_under_parent(): void
    {
        $parent = Task::factory()->create();
        $child = Task::factory()->create([
            'project_id' => $parent->project_id,
            'parent_id' => $parent->id,
        ]);

        $this->assertTrue($parent->subtasks->contains($child));
    }
}
