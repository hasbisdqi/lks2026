<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('umkm-profile', 'umkm.profile-form')->name('umkm.profile');
    Route::livewire('financings', 'umkm.financing-list')->name('umkm.financing.list');
    Route::livewire('financings/create', 'umkm.financing-form')->name('umkm.financing.create');
    Route::livewire('financings/{financing}/documents', 'umkm.document-upload')->name('umkm.financing.documents');
    Route::livewire('simulator', 'amortization-simulator')->name('simulator');

    // Approval Flow Routes
    Route::livewire('approvals', 'approval-list')
        ->middleware('role:Verifikator|Analis|Approver')
        ->name('approval.list');

    Route::livewire('financings/{financing}/detail', 'financing-detail')->name('financing.detail');

    // Admin Routes
    Route::livewire('admin/users', 'admin.user-management')
        ->middleware('role:Admin')
        ->name('admin.users');
});

require __DIR__.'/settings.php';
