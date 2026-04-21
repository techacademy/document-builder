<x-app-layout>
    <x-slot name="header">
        <h2 class="text-base font-semibold text-gray-800">Settings</h2>
    </x-slot>

    <div class="max-w-3xl space-y-5">
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Company Details --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4 pb-3 border-b border-gray-100">Company Details</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Company Name</label>
                        <input type="text" name="company_name"
                               value="{{ old('company_name', $settings['company_name'] ?? config('company.name')) }}"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Address</label>
                        <input type="text" name="company_address"
                               value="{{ old('company_address', $settings['company_address'] ?? config('company.address')) }}"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Phone</label>
                        <input type="text" name="company_phone"
                               value="{{ old('company_phone', $settings['company_phone'] ?? config('company.phone')) }}"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Email</label>
                        <input type="email" name="company_email"
                               value="{{ old('company_email', $settings['company_email'] ?? config('company.email')) }}"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            {{-- Logo --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4 pb-3 border-b border-gray-100">Company Logo</h3>
                @if(!empty($settings['logo']))
                    <div class="mb-4">
                        <p class="text-xs text-gray-500 mb-2">Current logo:</p>
                        <img src="{{ Storage::url($settings['logo']) }}" alt="Logo" class="h-16 object-contain border rounded p-1">
                    </div>
                @endif
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        {{ !empty($settings['logo']) ? 'Replace Logo' : 'Upload Logo' }}
                    </label>
                    <input type="file" name="logo" accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-1 text-xs text-gray-400">PNG, JPG or SVG — max 2MB. Will appear in PDF header.</p>
                    @error('logo')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Authorized Signature --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4 pb-3 border-b border-gray-100">Authorized Signature</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Signatory Name</label>
                        <input type="text" name="signature_name"
                               value="{{ old('signature_name', $settings['signature_name'] ?? config('company.sender_name')) }}"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="e.g. MD. Fahim Bakhtiar">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Signatory Title</label>
                        <input type="text" name="signature_title"
                               value="{{ old('signature_title', $settings['signature_title'] ?? config('company.sender_title')) }}"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="e.g. CEO & Co-Founder">
                    </div>
                </div>
                @if(!empty($settings['signature']))
                    <div class="mb-4">
                        <p class="text-xs text-gray-500 mb-2">Current signature image:</p>
                        <img src="{{ Storage::url($settings['signature']) }}" alt="Signature" class="h-14 object-contain border rounded p-1 bg-gray-50">
                    </div>
                @endif
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">
                        {{ !empty($settings['signature']) ? 'Replace Signature Image' : 'Upload Signature Image' }}
                    </label>
                    <input type="file" name="signature" accept="image/*"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-1 text-xs text-gray-400">PNG or JPG with transparent background — max 2MB.</p>
                    @error('signature')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Footer Text --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4 pb-3 border-b border-gray-100">PDF Footer Text</h3>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Footer / Additional Details</label>
                    <textarea name="footer_text" rows="3"
                              placeholder="e.g. This quotation is valid for 30 days. All prices are in BDT."
                              class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('footer_text', $settings['footer_text'] ?? '') }}</textarea>
                    <p class="mt-1 text-xs text-gray-400">Appears at the bottom of every PDF quotation.</p>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
