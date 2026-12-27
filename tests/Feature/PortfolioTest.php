<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_requires_owner(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/projects')->assertRedirect('/login');
        $this->post('/projects')->assertRedirect('/login');
        $this->seed();
        Message::create(['name' => 'Visitor', 'email' => 'test@example.org', 'subject' => 'Test', 'message' => 'Hello']);
        $this->actingAs(User::factory()->create());
        $this->get('/projects')->assertForbidden();
        $this->post('/projects')->assertForbidden();
        $this->put('/projects/1')->assertForbidden();
        $this->delete('/projects/1')->assertForbidden();
        $this->get('/inbox')->assertForbidden();
        $this->patch('/inbox/1')->assertForbidden();
    }

    public function test_owner_can_publish_edit_and_remove_a_valid_project(): void
    {
        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $data = ['description' => 'A poster', 'category' => 'Print'];
        $this->post('/projects', $data)->assertSessionHasErrors('title');
        $this->post('/projects', $data + ['title' => 'Work', 'project_url' => 'javascript:alert(1)'])->assertSessionHasErrors('project_url');
        $this->assertDatabaseCount('projects', 0);
        $this->post('/projects', $data + ['title' => 'First'])->assertRedirect('/projects');
        $id = Project::firstOrFail()->id;
        $this->get('/')->assertInertia(fn ($page) => $page->where('projects.0.title', 'First'));
        $this->put("/projects/$id", $data + ['title' => 'Revised'])->assertRedirect('/projects');
        $this->get('/')->assertInertia(fn ($page) => $page->where('projects.0.title', 'Revised'));
        $this->delete("/projects/$id")->assertRedirect('/projects');
        $this->get('/')->assertInertia(fn ($page) => $page->has('projects', 0));
    }
}
