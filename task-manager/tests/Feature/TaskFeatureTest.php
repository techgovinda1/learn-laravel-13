<?php

namespace Tests\Feature;

use App\Events\TaskCompleted;
use App\Listeners\SendTaskCompletedNotification;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskCompletedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TaskFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_completion_dispatches_once_even_when_the_title_is_edited_later(): void
    {
        $owner = User::factory()->create();
        $task = Task::factory()->for($owner)->create(['title' => 'Weekly report']);
        Event::fake([TaskCompleted::class]);

        $fields = ['title' => $task->title, 'status' => 'Completed', 'priority' => 'Normal'];
        $this->actingAs($owner)->put(route('tasks.update', $task), $fields)->assertRedirectToRoute('tasks.index');

        Event::assertDispatched(TaskCompleted::class, function (TaskCompleted $event) use ($task, $owner): bool {
            return $event->taskId === $task->id && $event->ownerId === $owner->id && $event->title === 'Weekly report';
        });

        $this->put(route('tasks.update', $task), array_replace($fields, ['title' => 'Revised report']))
            ->assertRedirectToRoute('tasks.index');

        Event::assertDispatchedTimes(TaskCompleted::class, 1);
    }

    public function test_completion_listener_sends_a_database_notification_to_the_owner(): void
    {
        $owner = User::factory()->create();
        $task = Task::factory()->for($owner)->create();
        Notification::fake();

        (new SendTaskCompletedNotification)->handle(new TaskCompleted($task->id, $owner->id, $task->title));

        Notification::assertSentTo($owner, TaskCompletedNotification::class, function (TaskCompletedNotification $notification, array $channels) use ($task): bool {
            return $channels === ['database'] && $notification->taskId === $task->id && $notification->title === $task->title;
        });
    }

    public function test_combined_filters_scope_results_and_survive_pagination(): void
    {
        $member = User::factory()->create();
        $tag = Tag::factory()->create(['name' => 'Urgent']);
        $matching = Task::factory()->for($member)->hasAttached($tag)->count(11)->create([
            'title' => 'Quarterly report',
            'status' => 'Pending',
        ]);

        Task::factory()->hasAttached($tag)->create(['title' => 'Another account report']);
        Task::factory()->for($member)->hasAttached($tag)->create(['title' => 'Completed report', 'status' => 'Completed']);
        Task::factory()->for($member)->create(['title' => 'Untagged report']);
        Task::factory()->for($member)->hasAttached($tag)->create(['title' => 'Office inventory']);

        $filters = ['q' => 'report', 'status' => 'Pending', 'tag' => $tag->id];
        $first = $this->actingAs($member)->get(route('tasks.index', $filters))
            ->assertOk()
            ->assertSee('Tags: Urgent')
            ->assertSee('rel="next"', false);

        $page = $first->viewData('tasks');
        $this->assertSame(11, $page->total());
        $this->assertSame($matching->pluck('id')->reverse()->take(10)->values()->all(), $page->pluck('id')->all());
        $this->assertSame(route('tasks.index', $filters + ['page' => 2]), $page->nextPageUrl());

        $second = $this->get($page->nextPageUrl())->assertOk();
        $this->assertSame([$matching->first()->id], $second->viewData('tasks')->pluck('id')->all());
    }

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
