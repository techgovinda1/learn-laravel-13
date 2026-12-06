<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class LessonThreeRoutesTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['GET', '/', 'Task Management System'])]
    #[TestWith(['GET', '/hello', 'Hello from Laravel!'])]
    #[TestWith(['GET', '/about', 'About Our Application'])]
    #[TestWith(['GET', '/contact', 'Contact Us'])]
    #[TestWith(['GET', '/tasks/5', 'Viewing task ID: 5'])]
    #[TestWith(['GET', '/search?keyword=PHP', 'Searching for: PHP'])]
    #[TestWith(['GET', '/task/5', 'Task ID: 5'])]
    #[TestWith(['GET', '/users/10/posts/25', 'User ID: 10, Post ID: 25'])]
    #[TestWith(['GET', '/welcome', 'Welcome, Guest!'])]
    #[TestWith(['GET', '/welcome/John', 'Welcome, John!'])]
    #[TestWith(['PUT', '/tasks/5', 'Updating task ID: 5'])]
    #[TestWith(['PATCH', '/tasks/5', 'Updating task status: 5'])]
    #[TestWith(['DELETE', '/tasks/5', 'Deleting task ID: 5'])]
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
        $task = Task::factory()->create(['title' => 'Practice Eloquent', 'priority' => 'High']);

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

    public function test_task_submission_echoes_the_title_as_plain_text(): void
    {
        $this->post('/tasks', ['title' => 'Learn Laravel'])
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertContent('Task submitted: Learn Laravel');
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
