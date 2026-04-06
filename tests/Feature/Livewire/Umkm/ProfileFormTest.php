<?php

use App\Models\UmkmProfile;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->user->assignRole('UMKM');
});

it('renders the umkm profile form', function () {
    $this->actingAs($this->user)
        ->get('/umkm-profile')
        ->assertSuccessful()
        ->assertSee('Profil UMKM');
});

it('can save a new umkm profile', function () {
    Livewire::actingAs($this->user)
        ->test('umkm.profile-form')
        ->set('nama_usaha', 'Toko Baru')
        ->set('alamat', 'Jl. Baru No. 1')
        ->set('jenis_usaha', 'Retail')
        ->set('omzet', 5000000)
        ->call('save')
        ->assertHasNoErrors();

    expect($this->user->fresh()->umkmProfile)->not->toBeNull()
        ->nama_usaha->toBe('Toko Baru')
        ->omzet->toEqual(5000000);
});

it('loads existing umkm profile data', function () {
    $profile = UmkmProfile::create([
        'user_id' => $this->user->id,
        'nama_usaha' => 'Toko Lama',
        'alamat' => 'Jl. Lama',
        'jenis_usaha' => 'Jasa',
        'omzet' => 2000000,
    ]);

    Livewire::actingAs($this->user)
        ->test('umkm.profile-form')
        ->assertSet('nama_usaha', 'Toko Lama')
        ->assertSet('omzet', 2000000.0);
});
