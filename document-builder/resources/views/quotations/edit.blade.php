<x-app-layout>
    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/jodit@4/es2021/jodit.min.css" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        .jodit-container { border-radius: 0.375rem !important; font-size: 13px; }
    </style>
    @endpush

    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('quotations.show', $quotation) }}" class="text-gray-400 hover:text-gray-600">← {{ $quotation->reference_no }}</a>
            <h2 class="text-xl font-semibold text-gray-800">Edit Quotation</h2>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="quotationForm(
             {{ json_encode($quotation->items->map(fn($i) => ['item_name' => $i->item_name, 'description' => $i->description ?? '', 'timeline' => $i->timeline ?? '', 'unit_price' => (float)$i->unit_price])->values()) }},
             {{ json_encode($quotation->sections->map(fn($s) => ['title' => $s->title, 'content' => $s->content])->values()) }}
         )"
         x-init="initAllQuills()">

        {{-- Client Quick-Add Modal --}}
        <div x-show="showClientModal" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
             @keydown.escape.window="showClientModal = false">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 p-6" @click.stop>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-800">Add New Client</h3>
                    <button type="button" @click="showClientModal = false" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" x-model="newClient.name"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                               placeholder="Client full name">
                        <p x-show="clientErrors.name" x-text="clientErrors.name" class="mt-1 text-xs text-red-600"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company / Organization</label>
                        <input type="text" x-model="newClient.company"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" x-model="newClient.email"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" x-model="newClient.phone"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3 mt-5">
                    <button type="button" @click="saveNewClient()" :disabled="clientSaving"
                            class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 disabled:opacity-50 transition-colors">
                        <span x-show="!clientSaving">Save Client</span>
                        <span x-show="clientSaving">Saving…</span>
                    </button>
                    <button type="button" @click="showClientModal = false"
                            class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200 transition-colors">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

        <form action="{{ route('quotations.update', $quotation) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Quotation Details --}}
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-base font-semibold text-gray-700 mb-1">Quotation Details</h3>
                <p class="text-xs text-gray-500 mb-4">Ref: <span class="font-mono font-semibold">{{ $quotation->reference_no }}</span></p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Client (required) --}}
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Client <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2">
                            <select name="client_id" id="client_id" required
                                    class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('client_id') border-red-500 @enderror">
                                <option value="">Select a client…</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}"
                                        {{ old('client_id', $quotation->client_id) == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}{{ $client->company ? ' — ' . $client->company : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" @click="showClientModal = true" title="Add new client"
                                    class="px-3 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors text-lg font-bold leading-none flex items-center">
                                +
                            </button>
                        </div>
                        @error('client_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    {{-- Subject --}}
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <input type="text" name="subject"
                               value="{{ old('subject', $quotation->subject) }}"
                               placeholder="e.g. Website Development Quotation for XYZ Corporation"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    {{-- Project (optional) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Project <span class="text-xs text-gray-400">(optional)</span>
                        </label>
                        <select name="project_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">— No project —</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}"
                                    {{ old('project_id', $quotation->project_id) == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }} — {{ $project->client->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @foreach(['draft','sent','accepted','rejected'] as $s)
                                <option value="{{ $s }}" {{ old('status', $quotation->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Valid Until --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Valid Until</label>
                        <input type="date" name="valid_until"
                               value="{{ old('valid_until', $quotation->valid_until?->format('Y-m-d')) }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>
                </div>
            </div>

            {{-- Line Items --}}
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-700">Line Items</h3>
                    <button type="button" @click="addItem()"
                            class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded hover:bg-indigo-700 transition-colors">
                        + Add Item
                    </button>
                </div>
                <div class="space-y-4">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 relative">
                            <button type="button" @click="removeItem(index)" x-show="items.length > 1"
                                    class="absolute top-3 right-3 text-gray-400 hover:text-red-500 text-xs transition-colors">✕ Remove</button>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Item Name <span class="text-red-500">*</span></label>
                                    <input type="text" :name="`items[${index}][item_name]`" x-model="item.item_name" required
                                           class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Timeline</label>
                                    <input type="text" :name="`items[${index}][timeline]`" x-model="item.timeline"
                                           class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Particulars / Description</label>
                                    <textarea :name="`items[${index}][description]`" x-model="item.description" rows="2"
                                              class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Price (BDT) <span class="text-red-500">*</span></label>
                                    <input type="number" :name="`items[${index}][unit_price]`" x-model.number="item.unit_price"
                                           min="0" step="0.01" required
                                           class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="mt-4 flex justify-end">
                    <div class="bg-indigo-50 border border-indigo-200 rounded-lg px-6 py-3 text-right">
                        <p class="text-xs text-gray-500 mb-1">Net Total (Exclusive of VAT & TAX)</p>
                        <p class="text-xl font-bold text-indigo-700">BDT <span x-text="total.toLocaleString('en-BD',{minimumFractionDigits:2})"></span></p>
                    </div>
                </div>
            </div>

            {{-- Additional Sections --}}
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <h3 class="text-base font-semibold text-gray-700">Additional Sections</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Add custom sections with rich formatted content</p>
                    </div>
                    <button type="button" @click="addSection()"
                            class="px-3 py-1.5 bg-gray-700 text-white text-xs font-medium rounded hover:bg-gray-900 transition-colors">
                        + Add Section
                    </button>
                </div>
                <div class="space-y-5 mt-4">
                    <template x-for="section in sections" :key="section._id">
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 border-b border-gray-200">
                                <input type="text" :name="`sections[${section._id}][title]`" x-model="section.title"
                                       placeholder="Section title…"
                                       class="flex-1 rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm font-medium">
                                <button type="button" @click="removeSection(section._id)"
                                        class="text-gray-400 hover:text-red-500 text-xs transition-colors whitespace-nowrap">✕ Remove</button>
                            </div>
                            <div class="p-4 bg-white">
                                <textarea :name="`sections[${section._id}][content]`" :id="`jodit-${section._id}`" style="width:100%;min-height:120px"></textarea>
                            </div>
                        </div>
                    </template>
                    <p x-show="sections.length === 0" class="text-sm text-gray-400 text-center py-6 border border-dashed border-gray-200 rounded-lg">
                        No additional sections. Click "+ Add Section" to add custom content blocks.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition-colors">
                    Update Quotation
                </button>
                <a href="{{ route('quotations.show', $quotation) }}"
                   class="px-6 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jodit@4/es2021/jodit.min.js"></script>
    <script>
    function quotationForm(existingItems, existingSections) {
        return {
            items: existingItems.length > 0 ? existingItems : [
                { item_name: '', description: '', timeline: '', unit_price: 0 }
            ],
            get total() {
                return this.items.reduce((sum, i) => sum + (parseFloat(i.unit_price) || 0), 0);
            },
            addItem() {
                this.items.push({ item_name: '', description: '', timeline: '', unit_price: 0 });
            },
            removeItem(index) {
                if (this.items.length > 1) this.items.splice(index, 1);
            },

            sections: existingSections.map((s, i) => ({ ...s, _id: i })),
            _counter: existingSections.length,
            _editors: {},

            initAllQuills() {
                this.$nextTick(() => {
                    this.sections.forEach(s => this._initQuill(s._id));
                });
            },
            addSection() {
                const id = this._counter++;
                this.sections.push({ _id: id, title: '', content: '' });
                this.$nextTick(() => this._initQuill(id));
            },
            removeSection(id) {
                if (this._editors[id]) {
                    this._editors[id].destruct();
                    delete this._editors[id];
                }
                this.sections = this.sections.filter(s => s._id !== id);
            },
            _initQuill(id) {
                const el = document.getElementById('jodit-' + id);
                if (!el || this._editors[id]) return;
                const section = this.sections.find(s => s._id === id);
                const editor = Jodit.make(el, {
                    height: 250,
                    toolbarAdaptive: false,
                    statusbar: false,
                    allowResizeX: false,
                    allowResizeY: true,
                    cleanHTML: { fillEmptyParagraph: false },
                    iframeStyle: 'body{font-family:sans-serif;font-size:13px;color:#333}ul{padding-left:20px;list-style-type:disc}ol{padding-left:20px;list-style-type:decimal}li{display:list-item;margin:2px 0}table{border-collapse:collapse;width:100%}td,th{border:1px solid #aaa;padding:4px 8px}',
                    buttons: 'bold,italic,underline,strikethrough,|,ul,ol,|,outdent,indent,|,paragraph,|,table,|,link,|,align,|,undo,redo,|,source',
                });
                if (section && section.content) {
                    editor.value = section.content;
                }
                this._editors[id] = editor;
            },

            showClientModal: false,
            newClient: { name: '', company: '', email: '', phone: '' },
            clientErrors: {},
            clientSaving: false,

            async saveNewClient() {
                this.clientErrors = {};
                if (!this.newClient.name.trim()) {
                    this.clientErrors = { name: 'Client name is required.' };
                    return;
                }
                this.clientSaving = true;
                try {
                    const resp = await fetch('{{ route('clients.quick') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(this.newClient),
                    });
                    const data = await resp.json();
                    if (!resp.ok) {
                        this.clientErrors = data.errors ?? { name: 'An error occurred.' };
                        this.clientSaving = false;
                        return;
                    }
                    const select = document.getElementById('client_id');
                    const label = data.name + (data.company ? ' — ' + data.company : '');
                    select.add(new Option(label, data.id, true, true));
                    select.value = data.id;
                    this.newClient = { name: '', company: '', email: '', phone: '' };
                    this.showClientModal = false;
                } catch (e) {
                    this.clientErrors = { name: 'Network error. Please try again.' };
                }
                this.clientSaving = false;
            }
        };
    }
    </script>
    @endpush
</x-app-layout>
