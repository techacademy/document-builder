<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use App\Models\Client;
use App\Models\Quotation;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    $stats = [
        'total'    => Quotation::count(),
        'draft'    => Quotation::where('status', 'draft')->count(),
        'sent'     => Quotation::where('status', 'sent')->count(),
        'accepted' => Quotation::where('status', 'accepted')->count(),
        'rejected' => Quotation::where('status', 'rejected')->count(),
        'clients'  => Client::count(),
        'projects' => Project::count(),
    ];
    $recent = Quotation::with(['client', 'project'])
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    return view('dashboard', compact('stats', 'recent'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Quotation Management
    Route::resource('quotations', QuotationController::class);
    Route::get('quotations/{quotation}/pdf', [QuotationController::class, 'pdf'])->name('quotations.pdf');

    // Quick-create client (AJAX modal on quotation form)
    Route::post('clients/quick', [ClientController::class, 'storeQuick'])->name('clients.quick');

    // Client & Project Management
    Route::resource('clients', ClientController::class)->except(['show']);
    Route::resource('projects', ProjectController::class)->except(['show']);

    // User & Role Management
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');

    // Settings
    Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';
