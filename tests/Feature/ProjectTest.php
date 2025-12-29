<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_project()
    {
        /** @var User $user */
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('projects.store'), [
                'name' => 'Test Project',
                'description' => 'Description here',
            ]);

        $response->assertRedirect(route('projects.index'));
        $this->assertDatabaseHas('projects', ['name' => 'Test Project']);
    }

    public function test_guest_cannot_create_project()
    {
        $response = $this->post(route('projects.store'), [
            'name' => 'Test Project',
            'description' => 'Description here',
        ]);

        $response->assertRedirect(route('login'));
    }
}
