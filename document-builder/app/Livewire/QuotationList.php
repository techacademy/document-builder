<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Quotation;
use Livewire\Component;
use Livewire\WithPagination;

class QuotationList extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $statusFilter = '';
    public string $clientFilter = '';
    public string $dateFrom     = '';
    public string $dateTo       = '';
    public string $minAmount    = '';
    public string $maxAmount    = '';
    public bool   $showFilters  = false;

    public function updatingSearch(): void      { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }
    public function updatingClientFilter(): void { $this->resetPage(); }
    public function updatingDateFrom(): void     { $this->resetPage(); }
    public function updatingDateTo(): void       { $this->resetPage(); }
    public function updatingMinAmount(): void    { $this->resetPage(); }
    public function updatingMaxAmount(): void    { $this->resetPage(); }

    public function toggleFilters(): void
    {
        $this->showFilters = ! $this->showFilters;
    }

    public function clearFilters(): void
    {
        $this->statusFilter = '';
        $this->clientFilter = '';
        $this->dateFrom     = '';
        $this->dateTo       = '';
        $this->minAmount    = '';
        $this->maxAmount    = '';
        $this->resetPage();
    }

    public function getActiveFilterCountProperty(): int
    {
        return collect([$this->statusFilter, $this->clientFilter, $this->dateFrom, $this->dateTo, $this->minAmount, $this->maxAmount])
            ->filter(fn ($v) => $v !== '')
            ->count();
    }

    public function render()
    {
        $clients = Client::orderBy('name')->get(['id', 'name', 'company']);

        $quotations = Quotation::with(['client', 'project'])
            ->when($this->search, function ($query) {
                $s = '%' . $this->search . '%';
                $query->where(function ($q) use ($s) {
                    $q->where('reference_no', 'like', $s)
                      ->orWhere('subject', 'like', $s)
                      ->orWhereHas('client', fn ($c) => $c->where('name', 'like', $s)->orWhere('company', 'like', $s))
                      ->orWhereHas('project', fn ($p) => $p->where('name', 'like', $s));
                });
            })
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->clientFilter, fn ($q) => $q->where('client_id', $this->clientFilter))
            ->when($this->dateFrom,     fn ($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo,       fn ($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->when($this->minAmount,    fn ($q) => $q->where('total_amount', '>=', (float) $this->minAmount))
            ->when($this->maxAmount,    fn ($q) => $q->where('total_amount', '<=', (float) $this->maxAmount))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $activeFilterCount = $this->getActiveFilterCountProperty();

        return view('livewire.quotation-list', compact('quotations', 'clients', 'activeFilterCount'));
    }
}
