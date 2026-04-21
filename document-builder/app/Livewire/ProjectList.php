<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Project;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $clientFilter = '';

    protected $queryString = [
        'search'       => ['except' => ''],
        'clientFilter' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingClientFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $projects = Project::with('client')
            ->withCount('quotations')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('projects.name', 'like', '%' . $this->search . '%')
                      ->orWhere('projects.description', 'like', '%' . $this->search . '%')
                      ->orWhereHas('client', fn ($c) => $c->where('name', 'like', '%' . $this->search . '%'));
                });
            })
            ->when($this->clientFilter, fn ($q) => $q->where('client_id', $this->clientFilter))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $clients = Client::orderBy('name')->get(['id', 'name']);

        return view('livewire.project-list', ['projects' => $projects, 'clients' => $clients]);
    }
}
