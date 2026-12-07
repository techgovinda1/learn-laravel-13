<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class LessonThreeRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    #[TestWith(['GET', '/', 'Task Management System'])]
    #[TestWith(['GET', '/hello', 'Hello from Laravel!'])]
    #[TestWith(['GET', '/about', 'About Our Application'])]
    #[TestWith(['GET', '/contact', 'Contact Us'])]
    #[TestWith(['GET', '/search?keyword=PHP', 'Searching for: PHP'])]
    #[TestWith(['GET', '/task/5', 'Task ID: 5'])]
    #[TestWith(['GET', '/users/10/posts/25', 'User ID: 10, Post ID: 25'])]
    #[TestWith(['GET', '/welcome', 'Welcome, Guest!'])]
    #[TestWith(['GET', '/welcome/John', 'Welcome, John!'])]
    public function test_lesson_routes_return_the_expected_response(string $method, string $path, string $expected): void
    {
        $this->call($method, $path)->assertOk()->assertContent($expected);
    }

    public function test_task_detail_rejects_a_non_numeric_id(): void
    {
        $this->get('/tasks/abc')->assertNotFound();
    }

    public function test_task_list_displays_database_tasks(): void
    {
        $task = Task::factory()->for(auth()->user())->create(['title' => 'Practice Eloquent', 'priority' => 'High']);

        $this->get('/tasks')
            ->assertOk()
            ->assertViewIs('tasks.index')
            ->assertSee('Practice Eloquent')
            ->assertSee('Priority: High')
            ->assertSee(route('tasks.show', $task->id));
    }

    public function test_create_form_posts_to_the_named_task_route(): void
    {
        $this->get('/tasks/create')
            ->assertOk()
            ->assertSee('action="'.route('tasks.store').'"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_task_can_be_created_viewed_updated_and_deleted(): void
    {
        $this->post(route('tasks.store'), [
            'title' => 'Learn Laravel',
            'status' => 'Pending',
            'priority' => 'Normal',
        ])->assertRedirectToRoute('tasks.index')->assertSessionHas('success', 'Task created.');

        $task = Task::where('title', 'Learn Laravel')->firstOrFail();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'user_id' => auth()->id()]);
        $this->get(route('tasks.show', $task))->assertOk()->assertSee($task->title);
        $this->get(route('tasks.edit', $task))->assertOk()->assertSee($task->title);

        $this->put(route('tasks.update', $task), [
            'title' => $task->title,
            'status' => 'Completed',
            'priority' => 'High',
        ])->assertRedirectToRoute('tasks.index')->assertSessionHas('success', 'Task updated.');

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'Completed', 'priority' => 'High']);

        $this->delete(route('tasks.destroy', $task))
            ->assertRedirectToRoute('tasks.index')
            ->assertSessionHas('success', 'Task deleted.');

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
        $this->get(route('tasks.show', $task))->assertNotFound();
    }

    public function test_invalid_task_input_does_not_create_a_record(): void
    {
        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), ['status' => 'Unknown', 'priority' => 'Normal'])
            ->assertRedirectToRoute('tasks.create')
            ->assertSessionHasErrors([
                'title' => 'Please enter a task title.',
                'status' => 'Please select a valid task status.',
            ]);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_invalid_edit_preserves_submitted_input_and_existing_task(): void
    {
        $task = Task::factory()->for(auth()->user())->create(['title' => 'Original title']);
        $editUrl = route('tasks.edit', $task);

        $response = $this->from($editUrl)->put(route('tasks.update', $task), [
            'title' => 'Draft title',
            'status' => 'Completed',
            'priority' => 'Urgent',
            'due_date' => '2026-02-30',
        ])->assertRedirect($editUrl)
            ->assertSessionHasErrors(['priority', 'due_date'])
            ->assertSessionHasInput('title', 'Draft title');

        $sessionCookie = $response->getCookie(config('session.cookie'), decrypt: false);

        $this->withUnencryptedCookie($sessionCookie->getName(), $sessionCookie->getValue())
            ->get($editUrl)
            ->assertOk()
            ->assertSee('role="alert"', false)
            ->assertSee('value="Draft title"', false)
            ->assertSee('Please select a valid task priority.');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original title',
            'status' => 'Pending',
        ]);
    }

    public function test_other_users_tasks_are_hidden_from_every_task_route(): void
    {
        $foreignTask = Task::factory()->create(['title' => 'Another user private task']);
        $this->get(route('tasks.index'))->assertOk()->assertDontSee($foreignTask->title);
        $this->get(route('tasks.show', $foreignTask))->assertForbidden();
        $this->get(route('tasks.edit', $foreignTask))->assertForbidden();
        $this->put(route('tasks.update', $foreignTask))->assertForbidden();
        $this->delete(route('tasks.destroy', $foreignTask))->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $foreignTask->id, 'title' => $foreignTask->title]);
    }

    public function test_task_links_render_the_named_route_urls(): void
    {
        $this->get('/task-links')
            ->assertOk()
            ->assertSee(route('tasks.index'))
            ->assertSee(route('tasks.create'));
    }

    public function test_about_view_is_still_available(): void
    {
        $this->get('/about1')->assertOk()->assertViewIs('about');
    }
}
