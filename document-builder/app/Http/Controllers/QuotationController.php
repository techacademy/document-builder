<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class QuotationController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view quotations',   only: ['index', 'show', 'pdf']),
            new Middleware('permission:create quotations', only: ['create', 'store']),
            new Middleware('permission:edit quotations',   only: ['edit', 'update']),
            new Middleware('permission:delete quotations', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $statusFilter = trim($request->get('status', ''));
        $clientFilter = trim($request->get('client_id', ''));
        $dateFrom     = trim($request->get('date_from', ''));
        $dateTo       = trim($request->get('date_to', ''));
        $minAmount    = trim($request->get('min_amount', ''));
        $maxAmount    = trim($request->get('max_amount', ''));

        $quotations = Quotation::with(['client', 'project'])
            ->when($statusFilter !== '',                          fn ($q) => $q->where('status', $statusFilter))
            ->when($clientFilter !== '',                          fn ($q) => $q->where('client_id', $clientFilter))
            ->when($dateFrom !== '',                              fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo !== '',                                fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->when($minAmount !== '' && is_numeric($minAmount),   fn ($q) => $q->where('total_amount', '>=', (float) $minAmount))
            ->when($maxAmount !== '' && is_numeric($maxAmount),   fn ($q) => $q->where('total_amount', '<=', (float) $maxAmount))
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $clients = Client::orderBy('name')->get(['id', 'name', 'company']);

        $filters = compact('statusFilter', 'clientFilter', 'dateFrom', 'dateTo', 'minAmount', 'maxAmount');

        return view('quotations.index', compact('quotations', 'clients', 'filters'));
    }

    public function create()
    {
        $clients  = Client::orderBy('name')->get();
        $projects = Project::with('client')->orderBy('name')->get();
        return view('quotations.create', compact('clients', 'projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'           => ['required', 'exists:clients,id'],
            'project_id'          => ['nullable', 'exists:projects,id'],
            'status'              => ['required', 'in:draft,sent,accepted,rejected'],
            'valid_until'         => ['nullable', 'date'],
            'subject'             => ['nullable', 'string', 'max:500'],
            'notes'               => ['nullable', 'string'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.item_name'   => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string'],
            'items.*.timeline'    => ['nullable', 'string', 'max:100'],
            'items.*.unit_price'  => ['required', 'numeric', 'min:0'],
            'sections'            => ['nullable', 'array'],
            'sections.*.title'    => ['required_with:sections.*', 'string', 'max:255'],
            'sections.*.content'  => ['nullable', 'string'],
        ]);

        $quotation = Quotation::create([
            'reference_no' => Quotation::generateReferenceNo(),
            'client_id'    => $validated['client_id'],
            'project_id'   => $validated['project_id'] ?? null,
            'created_by'   => auth()->id(),
            'status'       => $validated['status'],
            'valid_until'  => $validated['valid_until'] ?? null,
            'subject'      => $validated['subject'] ?? null,
            'notes'        => $validated['notes'] ?? null,
            'total_amount' => 0,
        ]);

        foreach ($validated['items'] as $index => $item) {
            $price = (float) $item['unit_price'];
            $quotation->items()->create([
                'item_name'   => $item['item_name'],
                'description' => $item['description'] ?? null,
                'timeline'    => $item['timeline'] ?? null,
                'quantity'    => 1,
                'unit_price'  => $price,
                'subtotal'    => $price,
                'sort_order'  => $index,
            ]);
        }

        $quotation->recalculateTotal();

        if (!empty($validated['sections'])) {
            $sortOrder = 0;
            foreach ($validated['sections'] as $section) {
                if (!empty($section['title'])) {
                    $quotation->sections()->create([
                        'title'      => $section['title'],
                        'content'    => $section['content'] ?? '',
                        'sort_order' => $sortOrder++,
                    ]);
                }
            }
        }

        return redirect()->route('quotations.show', $quotation)
            ->with('success', "Quotation {$quotation->reference_no} created successfully.");
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['client', 'project.client', 'creator', 'items', 'sections']);
        return view('quotations.show', compact('quotation'));
    }

    public function edit(Quotation $quotation)
    {
        $quotation->load(['items', 'sections']);
        $clients  = Client::orderBy('name')->get();
        $projects = Project::with('client')->orderBy('name')->get();
        return view('quotations.edit', compact('quotation', 'clients', 'projects'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'client_id'           => ['required', 'exists:clients,id'],
            'project_id'          => ['nullable', 'exists:projects,id'],
            'status'              => ['required', 'in:draft,sent,accepted,rejected'],
            'valid_until'         => ['nullable', 'date'],
            'subject'             => ['nullable', 'string', 'max:500'],
            'notes'               => ['nullable', 'string'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.item_name'   => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string'],
            'items.*.timeline'    => ['nullable', 'string', 'max:100'],
            'items.*.unit_price'  => ['required', 'numeric', 'min:0'],
            'sections'            => ['nullable', 'array'],
            'sections.*.title'    => ['required_with:sections.*', 'string', 'max:255'],
            'sections.*.content'  => ['nullable', 'string'],
        ]);

        $quotation->update([
            'client_id'   => $validated['client_id'],
            'project_id'  => $validated['project_id'] ?? null,
            'status'      => $validated['status'],
            'valid_until' => $validated['valid_until'] ?? null,
            'subject'     => $validated['subject'] ?? null,
            'notes'       => $validated['notes'] ?? null,
        ]);

        $quotation->items()->delete();
        foreach ($validated['items'] as $index => $item) {
            $price = (float) $item['unit_price'];
            $quotation->items()->create([
                'item_name'   => $item['item_name'],
                'description' => $item['description'] ?? null,
                'timeline'    => $item['timeline'] ?? null,
                'quantity'    => 1,
                'unit_price'  => $price,
                'subtotal'    => $price,
                'sort_order'  => $index,
            ]);
        }
        $quotation->recalculateTotal();

        $quotation->sections()->delete();
        if (!empty($validated['sections'])) {
            $sortOrder = 0;
            foreach ($validated['sections'] as $section) {
                if (!empty($section['title'])) {
                    $quotation->sections()->create([
                        'title'      => $section['title'],
                        'content'    => $section['content'] ?? '',
                        'sort_order' => $sortOrder++,
                    ]);
                }
            }
        }

        return redirect()->route('quotations.show', $quotation)
            ->with('success', "Quotation {$quotation->reference_no} updated successfully.");
    }

    public function destroy(Quotation $quotation)
    {
        $ref = $quotation->reference_no;
        $quotation->delete();
        return redirect()->route('quotations.index')
            ->with('success', "Quotation {$ref} deleted.");
    }

    public function pdf(Quotation $quotation)
    {
        $quotation->load(['client', 'project', 'creator', 'items', 'sections']);

        $s = Setting::getAll();
        $company = [
            'name'           => $s['company_name']    ?? config('company.name'),
            'address'        => $s['company_address']  ?? config('company.address'),
            'phone'          => $s['company_phone']    ?? config('company.phone'),
            'email'          => $s['company_email']    ?? config('company.email'),
            'footer_text'    => $s['footer_text']      ?? null,
            'sender_name'    => $s['signature_name']   ?? config('company.sender_name'),
            'sender_title'   => $s['signature_title']  ?? config('company.sender_title'),
            'sender_phone'   => config('company.sender_phone'),
            'sender_email'   => config('company.sender_email'),
        ];

        $logoBase64 = $this->imageToBase64($s['logo'] ?? null);
        $signatureBase64 = $this->imageToBase64($s['signature'] ?? null);

        $pdf = Pdf::loadView('quotations.pdf', compact('quotation', 'company', 'logoBase64', 'signatureBase64'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($quotation->reference_no . '.pdf');
    }

    private function imageToBase64(?string $storagePath): ?string
    {
        if (!$storagePath) return null;
        $path = storage_path('app/public/' . $storagePath);
        if (!file_exists($path)) return null;
        $mime = mime_content_type($path);
        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }
}
