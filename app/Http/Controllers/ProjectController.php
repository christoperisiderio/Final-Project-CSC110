<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function portfolio(): Response
    {
        return Inertia::render('Welcome', ['projects' => Project::latest('id')->get()]);
    }

    public function index(): Response
    {
        return Inertia::render('Projects', ['projects' => Project::latest('id')->get()]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        Project::create($request->validated());
        return to_route('projects.index');
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());
        return to_route('projects.index');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        return to_route('projects.index');
    }
}
