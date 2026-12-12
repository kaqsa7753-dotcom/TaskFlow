<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_requests_are_rejected(): void
    {
        $this->getJson('/api/tasks')->assertUnauthorized();
        $this->postJson('/api/tasks', ['title' => 'Test'])->assertUnauthorized();
    }

    public function test_authenticated_user_can_perform_crud_with_sanctum_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        $headers = ['Authorization' => 'Bearer ' . $token];

        // Create
        $createResponse = $this->withHeaders($headers)->postJson('/api/tasks', [
            'title' => 'API Task',
            'description' => 'Created via Sanctum API',
            'status' => Task::STATUS_IN_PROGRESS,
            'due_date' => '2026-12-30',
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.title', 'API Task')
            ->assertJsonPath('data.status', Task::STATUS_IN_PROGRESS);

        $taskId = $createResponse->json('data.id');

        // List + search/filter
        $this->withHeaders($headers)
            ->getJson('/api/tasks?search=Sanctum&status=In+Progress')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $taskId);

        // Show
        $this->withHeaders($headers)
            ->getJson("/api/tasks/{$taskId}")
            ->assertOk()
            ->assertJsonPath('data.title', 'API Task');

        // Update
        $this->withHeaders($headers)
            ->putJson("/api/tasks/{$taskId}", [
                'title' => 'API Task Updated',
                'status' => Task::STATUS_COMPLETED,
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'API Task Updated')
            ->assertJsonPath('data.status', Task::STATUS_COMPLETED);

        // Delete
        $this->withHeaders($headers)
            ->deleteJson("/api/tasks/{$taskId}")
            ->assertOk()
            ->assertJsonPath('message', 'Task deleted successfully.');

        $this->assertDatabaseMissing('tasks', ['id' => $taskId]);
    }

    public function test_api_validation_rejects_invalid_data(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->postJson('/api/tasks', [
                'title' => '',
                'status' => 'Invalid',
                'due_date' => 'bad-date',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'status', 'due_date']);
    }

    public function test_user_cannot_access_another_users_task_via_api(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = $owner->tasks()->create([
            'title' => 'Owner Only',
            'status' => Task::STATUS_PENDING,
        ]);

        $token = $otherUser->createToken('other-token')->plainTextToken;
        $headers = ['Authorization' => 'Bearer ' . $token];

        $this->withHeaders($headers)->getJson("/api/tasks/{$task->id}")->assertForbidden();
        $this->withHeaders($headers)->putJson("/api/tasks/{$task->id}", ['title' => 'Hacked'])->assertForbidden();
        $this->withHeaders($headers)->deleteJson("/api/tasks/{$task->id}")->assertForbidden();
    }
}
