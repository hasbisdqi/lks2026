<?php

use App\Models\UmkmProfile;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->user->assignRole('UMKM');
});

it('redirects to profile form if umkm profile is missing', function () {
    $this->actingAs($this->user)
        ->get('/financings/create')
        ->assertRedirect('/umkm-profile');
});

it('renders financing form if profile exists', function () {
    UmkmProfile::create([
        'user_id' => $this->user->id,
        'nama_usaha' => 'Test',
        'alamat' => 'Test',
        'jenis_usaha' => 'Test',
        'omzet' => 10000,
    ]);

    $this->actingAs($this->user)
        ->get('/financings/create')
        ->assertSuccessful()
        ->assertSee('Pengajuan Pembiayaan');
});

it('can submit a financing request', function () {
    UmkmProfile::create([
        'user_id' => $this->user->id,
        'nama_usaha' => 'Test',
        'alamat' => 'Test',
        'jenis_usaha' => 'Test',
        'omzet' => 10000,
    ]);

    Livewire::actingAs($this->user)
        ->test('umkm.financing-form')
        ->set('amount', 5000000)
        ->set('tenor', 12)
        ->set('purpose', 'Ekspansi cabang baru')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect('/financings');

    $this->assertDatabaseHas('financings', [
        'user_id' => $this->user->id,
        'amount' => 5000000,
        'tenor' => 12,
        'status' => 'submitted',
    ]);
});

it('renders the financing list', function () {
    $this->actingAs($this->user)
        ->get('/financings')
        ->assertSuccessful()
        ->assertSee('Daftar Pembiayaan');
});
