<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:super-admin|admin'),
        ];
    }

    public function edit(): View
    {
        $settings = Setting::getAll();
        return view('settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'company_name'    => ['nullable', 'string', 'max:255'],
            'company_address' => ['nullable', 'string', 'max:500'],
            'company_phone'   => ['nullable', 'string', 'max:50'],
            'company_email'   => ['nullable', 'email', 'max:255'],
            'footer_text'     => ['nullable', 'string'],
            'signature_name'  => ['nullable', 'string', 'max:255'],
            'signature_title' => ['nullable', 'string', 'max:255'],
            'logo'            => ['nullable', 'image', 'max:2048'],
            'signature'       => ['nullable', 'image', 'max:2048'],
        ]);

        $textKeys = [
            'company_name', 'company_address', 'company_phone',
            'company_email', 'footer_text', 'signature_name', 'signature_title',
        ];

        foreach ($textKeys as $key) {
            Setting::set($key, $request->input($key, ''));
        }

        if ($request->hasFile('logo')) {
            if ($old = Setting::get('logo')) {
                Storage::disk('public')->delete($old);
            }
            Setting::set('logo', $request->file('logo')->store('settings', 'public'));
        }

        if ($request->hasFile('signature')) {
            if ($old = Setting::get('signature')) {
                Storage::disk('public')->delete($old);
            }
            Setting::set('signature', $request->file('signature')->store('settings', 'public'));
        }

        return back()->with('success', 'Settings saved successfully.');
    }
}
