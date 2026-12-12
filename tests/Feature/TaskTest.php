<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_task(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'user_id' => $otherUser->id, // should be ignored
            'title' => 'Build TaskFlow CRUD',
            'description' => 'Implement web CRUD with Bootstrap 5.',
            'status' => Task::STATUS_IN_PROGRESS,
            'due_date' => '2026-12-20',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => 'Build TaskFlow CRUD',
            'status' => Task::STATUS_IN_PROGRESS,
        ]);
    }

    public function test_authenticated_user_can_update_own_task(): void
    {
        $user = User::factory()->create();
        $task = $user->tasks()->create([
            'title' => 'Old Title',
            'status' => Task::STATUS_PENDING,
        ]);

        $response = $this->actingAs($user)->put(route('tasks.update', $task), [
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'status' => Task::STATUS_COMPLETED,
            'due_date' => '2026-12-25',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Title',
            'status' => Task::STATUS_COMPLETED,
        ]);
    }

    public function test_authenticated_user_can_delete_own_task(): void
    {
        $user = User::factory()->create();
        $task = $user->tasks()->create([
            'title' => 'Task to delete',
            'status' => Task::STATUS_PENDING,
        ]);

        $response = $this->actingAs($user)->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_task_validation_rejects_invalid_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'title' => '',
            'status' => 'InvalidStatus',
            'due_date' => 'not-a-date',
        ]);

        $response->assertSessionHasErrors(['title', 'status', 'due_date']);
    }

    public function test_user_cannot_access_another_users_task(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $task = $owner->tasks()->create([
            'title' => 'Private Task',
            'status' => Task::STATUS_PENDING,
        ]);

        $this->actingAs($otherUser)->get(route('tasks.show', $task))->assertForbidden();
        $this->actingAs($otherUser)->get(route('tasks.edit', $task))->assertForbidden();
        $this->actingAs($otherUser)->put(route('tasks.update', $task), [
            'title' => 'Hacked',
            'status' => Task::STATUS_COMPLETED,
        ])->assertForbidden();
        $this->actingAs($otherUser)->delete(route('tasks.destroy', $task))->assertForbidden();
    }

    public function test_guest_cannot_access_task_routes(): void
    {
        $owner = User::factory()->create();
        $task = $owner->tasks()->create([
            'title' => 'Owner Task',
            'status' => Task::STATUS_PENDING,
        ]);

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('tasks.index'))->assertRedirect(route('login'));
        $this->post(route('tasks.store'), ['title' => 'Test'])->assertRedirect(route('login'));
        $this->get(route('tasks.show', $task))->assertRedirect(route('login'));
        $this->get(route('tasks.edit', $task))->assertRedirect(route('login'));
        $this->put(route('tasks.update', $task), ['title' => 'Test'])->assertRedirect(route('login'));
        $this->delete(route('tasks.destroy', $task))->assertRedirect(route('login'));
    }

    public function test_user_can_search_tasks_by_title_and_description(): void
    {
        $user = User::factory()->create();
        $user->tasks()->create(['title' => 'Deploy API', 'description' => 'Push to staging', 'status' => Task::STATUS_PENDING]);
        $user->tasks()->create(['title' => 'Write Docs', 'description' => 'Document endpoints', 'status' => Task::STATUS_PENDING]);

        $this->actingAs($user)
            ->get(route('dashboard', ['search' => 'Deploy']))
            ->assertOk()
            ->assertSee('Deploy API')
            ->assertDontSee('Write Docs');

        $this->actingAs($user)
            ->get(route('dashboard', ['search' => 'endpoints']))
            ->assertOk()
            ->assertSee('Write Docs')
            ->assertDontSee('Deploy API');
    }

    public function test_user_can_filter_tasks_by_status_and_combine_with_search(): void
    {
        $user = User::factory()->create();
        $user->tasks()->create(['title' => 'Alpha Pending', 'status' => Task::STATUS_PENDING]);
        $user->tasks()->create(['title' => 'Alpha Completed', 'status' => Task::STATUS_COMPLETED]);
        $user->tasks()->create(['title' => 'Beta Completed', 'status' => Task::STATUS_COMPLETED]);

        $this->actingAs($user)
            ->get(route('dashboard', ['status' => Task::STATUS_COMPLETED]))
            ->assertOk()
            ->assertSee('Alpha Completed')
            ->assertSee('Beta Completed')
            ->assertDontSee('Alpha Pending');

        $this->actingAs($user)
            ->get(route('dashboard', ['search' => 'Alpha', 'status' => Task::STATUS_COMPLETED]))
            ->assertOk()
            ->assertSee('Alpha Completed')
            ->assertDontSee('Alpha Pending')
            ->assertDontSee('Beta Completed');
    }

    public function test_dashboard_displays_accurate_user_statistics(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->tasks()->create(['title' => 'T1', 'status' => Task::STATUS_PENDING, 'due_date' => now()->subDay()->toDateString()]);
        $user->tasks()->create(['title' => 'T2', 'status' => Task::STATUS_IN_PROGRESS, 'due_date' => now()->addDay()->toDateString()]);
        $user->tasks()->create(['title' => 'T3', 'status' => Task::STATUS_COMPLETED, 'due_date' => now()->subDay()->toDateString()]);
        $otherUser->tasks()->create(['title' => 'Other', 'status' => Task::STATUS_PENDING]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', [
            'total' => 3,
            'pending' => 1,
            'in_progress' => 1,
            'completed' => 1,
            'overdue' => 1,
        ]);
    }
}
