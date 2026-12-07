<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_change_and_clear_shared_tags(): void
    {
        $owner = User::factory()->create();
        $task = Task::factory()->for($owner)->create();
        $otherTask = Task::factory()->for($owner)->create();
        $urgent = Tag::factory()->create(['name' => 'Urgent']);
        $office = Tag::factory()->create(['name' => 'Office']);
        $task->tags()->attach($urgent);
        $otherTask->tags()->attach($urgent);

        $fields = ['title' => $task->title, 'status' => 'Pending', 'priority' => 'Normal'];

        $this->actingAs($owner)
            ->put(route('tasks.update', $task), $fields + ['tag_ids' => [$office->id]])
            ->assertRedirectToRoute('tasks.index');

        $this->assertDatabaseHas('tag_task', ['task_id' => $task->id, 'tag_id' => $office->id]);
        $this->assertDatabaseMissing('tag_task', ['task_id' => $task->id, 'tag_id' => $urgent->id]);
        $this->get(route('tasks.edit', $task))->assertOk()->assertSee('value="'.$office->id.'" selected', false);
        $this->get(route('tasks.show', $task))->assertOk()->assertSee('Office');

        $this->put(route('tasks.update', $task), $fields)->assertRedirectToRoute('tasks.index');

        $this->assertDatabaseMissing('tag_task', ['task_id' => $task->id]);
        $this->assertDatabaseHas('tag_task', ['task_id' => $otherTask->id, 'tag_id' => $urgent->id]);
        $this->assertDatabaseCount('tags', 2);
    }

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
