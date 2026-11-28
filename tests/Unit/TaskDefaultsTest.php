<?php

namespace Tests\Unit;

use App\Models\Task;
use PHPUnit\Framework\TestCase;

class TaskDefaultsTest extends TestCase
{
    public function test_a_new_task_starts_as_todo(): void
    {
        $this->assertSame('todo', (new Task)->status);
    }
}
