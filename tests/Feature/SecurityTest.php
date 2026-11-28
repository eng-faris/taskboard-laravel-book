<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_blade_escapes_script_tags(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user, 'owner')->create([
            'name' => '<script>alert(1)</script>',
        ]);

        $this->actingAs($user)->get("/projects/{$project->id}")
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_role_cannot_be_mass_assigned_on_register(): void
    {
        $this->post('/register', [
            'name' => 'Eve',
            'email' => 'eve@example.com',
            'password' => 'secret-pass-1',
            'password_confirmation' => 'secret-pass-1',
            'role' => 'admin',
        ]);

        $this->assertSame('member', User::firstWhere('email', 'eve@example.com')->role);
    }

    public function test_search_term_is_bound_not_concatenated(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->for($user, 'owner')->create();
        $project->tasks()->create(['title' => 'Normal task']);

        $sql = $project->tasks()->search("x' OR '1'='1")->toSql();

        $this->assertStringContainsString('like ?', $sql);
        $this->assertStringNotContainsString("OR '1'='1", $sql);
        $this->assertCount(0, $project->tasks()->search("x' OR '1'='1")->get());
    }

    public function test_csrf_is_enforced_when_enabled(): void
    {
        // The CSRF middleware skips itself when the app environment is "testing",
        // so we change the environment name to see the real protection at work.
        $this->app['env'] = 'local';
        $user = User::factory()->create();

        $this->actingAs($user)->post('/projects', ['name' => 'No token'])
            ->assertStatus(419);
    }

    public function test_project_owner_cannot_be_chosen_by_the_request(): void
    {
        $actor = User::factory()->create();
        $victim = User::factory()->create();

        $this->actingAs($actor)->post('/projects', [
            'name' => 'Sneaky',
            'user_id' => $victim->id,
        ])->assertRedirect();

        $this->assertSame($actor->id, Project::firstWhere('name', 'Sneaky')->user_id);
    }

    public function test_task_cannot_be_moved_to_another_project_by_update(): void
    {
        $owner = User::factory()->create();
        $mine = Project::factory()->for($owner, 'owner')->create();
        $theirs = Project::factory()->create();
        $task = $mine->tasks()->create(['title' => 'Stay put']);

        $this->actingAs($owner)->put("/tasks/{$task->id}", [
            'title' => 'Renamed',
            'project_id' => $theirs->id,
        ])->assertRedirect();

        $task->refresh();
        $this->assertSame('Renamed', $task->title);
        $this->assertSame($mine->id, $task->project_id);
    }
}
