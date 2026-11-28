<?php

namespace Tests\Feature;

use App\Jobs\SendProjectDigest;
use App\Mail\ProjectDigest;
use App\Models\Project;
use App\Models\User;
use App\Notifications\TaskAssigned;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class QueueMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_digest_request_dispatches_a_job(): void
    {
        Queue::fake();
        $user = User::factory()->create();
        $project = Project::factory()->for($user, 'owner')->create();

        $this->actingAs($user)->post("/projects/{$project->id}/digest")->assertRedirect();

        Queue::assertPushed(SendProjectDigest::class);
    }

    public function test_job_sends_the_digest_mail(): void
    {
        Mail::fake();
        $project = Project::factory()->create();

        (new SendProjectDigest($project))->handle();

        Mail::assertSent(ProjectDigest::class, fn ($mail) => $mail->hasTo($project->owner->email));
    }

    public function test_assigning_a_task_notifies_the_assignee(): void
    {
        Notification::fake();
        $owner = User::factory()->create();
        $assignee = User::factory()->create();
        $project = Project::factory()->for($owner, 'owner')->create();

        $this->actingAs($owner)->post("/projects/{$project->id}/tasks", [
            'title' => 'Review',
            'assignee_id' => $assignee->id,
        ])->assertRedirect();

        Notification::assertSentTo($assignee, TaskAssigned::class);
    }
}
