<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_test_creates_one_user(): void
    {
        User::factory()->create();

        $this->assertDatabaseCount('users', 1);
    }

    public function test_second_test_starts_with_an_empty_table(): void
    {
        $this->assertDatabaseCount('users', 0);

        User::factory()->create();

        $this->assertDatabaseCount('users', 1);
    }
}
