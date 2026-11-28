<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_cannot_create_a_project(): void
    {
        $this->post('/projects', ['name' => 'Launch'])->assertRedirect('/login');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_a_member_can_create_a_project(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)->post('/projects', ['name' => 'Launch'])->assertRedirect();

        $this->assertDatabaseHas('projects', ['name' => 'Launch', 'user_id' => $member->id]);
    }
}
