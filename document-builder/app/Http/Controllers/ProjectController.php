<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProjectController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view projects',   only: ['index']),
            new Middleware('permission:create projects', only: ['create', 'store']),
            new Middleware('permission:edit projects',   only: ['edit', 'update']),
            new Middleware('permission:delete projects', only: ['destroy']),
        ];
    }
    public function index(Request $request)
    {
        $search       = trim($request->get('search', ''));
        $clientFilter = trim($request->get('client_id', ''));

        $projects = Project::with('client')
            ->withCount('quotations')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('projects.name', 'like', '%'.$search.'%')
                       ->orWhere('projects.description', 'like', '%'.$search.'%')
                       ->orWhereHas('client', fn ($c) => $c->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when($clientFilter !== '', fn ($q) => $q->where('client_id', $clientFilter))
            ->orderBy('projects.name')
            ->paginate(20)
            ->withQueryString();

        $clients = Client::orderBy('name')->get(['id', 'name']);

        return view('projects.index', compact('projects', 'clients', 'search', 'clientFilter'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        return view('projects.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'   => ['required', 'exists:clients,id'],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Project::create($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        abort(404);
    }

    public function edit(Project $project)
    {
        $clients = Client::orderBy('name')->get();
        return view('projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'client_id'   => ['required', 'exists:clients,id'],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
