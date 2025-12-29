<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_task_to_own_project()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $project = Project::factory()->for($user)->create();

        $response = $this->actingAs($user)
            ->post(route('projects.tasks.store', $project), [
                'title' => 'New Task'
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', ['title' => 'New Task']);
    }

    public function test_user_cannot_add_task_to_other_users_project()
    {
        /** @var \App\Models\User $user1 */
        $user1 = User::factory()->create();
        /** @var \App\Models\User $user2 */
        $user2 = User::factory()->create();
        $project = Project::factory()->for($user2)->create();

        $response = $this->actingAs($user1)
            ->post(route('projects.tasks.store', $project), [
                'title' => 'Hacker Task'
            ]);

        $response->assertForbidden();
    }
}
