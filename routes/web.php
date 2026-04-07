<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JobScannerController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    $myScans = \App\Models\JobPosting::where('user_id', auth()->id())->latest()->get();
    return view('dashboard', compact('myScans'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Admin routes protected by auth
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});

// Public Scanner Routes
Route::get('/scan', [JobScannerController::class, 'create'])->name('scanner.create');
Route::post('/scan', [JobScannerController::class, 'store'])->name('scanner.store');
Route::get('/scan/result/{job}', [JobScannerController::class, 'show'])->name('scanner.result');

// Community confirmation (optional: could be public or auth-only. Keeping public for now as requested for scanning)
Route::post('/scan/confirm-scam/{job}', [JobScannerController::class, 'confirmScam'])->name('scanner.confirm-scam');

require __DIR__.'/auth.php';
