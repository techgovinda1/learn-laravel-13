<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_task_list(): void
    {
        $this->get(route('tasks.index'))->assertRedirectToRoute('login');
    }

    public function test_member_sees_only_their_tasks_in_the_list(): void
    {
        $member = User::factory()->create();
        $owned = Task::factory()->for($member)->create(['title' => 'My weekly report']);
        $other = Task::factory()->create(['title' => 'Another account report']);

        $this->actingAs($member)->get(route('tasks.index'))
            ->assertOk()
            ->assertSee($owned->title)
            ->assertSee('Priority: Normal')
            ->assertSee(route('tasks.show', $owned))
            ->assertDontSee($other->title);
    }

    public function test_member_cannot_open_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewIs('admin.dashboard');
    }
}
