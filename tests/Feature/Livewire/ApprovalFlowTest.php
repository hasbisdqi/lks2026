<?php

use App\Enums\FinancingStatus;
use App\Models\Financing;
use App\Models\User;

beforeEach(function () {
    $this->umkm = User::factory()->create();
    $this->umkm->assignRole('UMKM');

    $this->verifikator = User::factory()->create();
    $this->verifikator->assignRole('Verifikator');

    $this->analis = User::factory()->create();
    $this->analis->assignRole('Analis');

    $this->financing = Financing::factory()->create([
        'user_id' => $this->umkm->id,
        'status' => FinancingStatus::Submitted,
    ]);
});

it('shows submitted financings to verifikator', function () {
    $this->actingAs($this->verifikator)
        ->get('/approvals')
        ->assertSuccessful()
        ->assertSee($this->financing->nomor_pengajuan);
});

it('hides submitted financings from analis', function () {
    $this->actingAs($this->analis)
        ->get('/approvals')
        ->assertSuccessful()
        ->assertDontSee($this->financing->nomor_pengajuan);
});

it('allows verifikator to approve financing', function () {
    Livewire::actingAs($this->verifikator)
        ->test('financing-detail', ['financing' => $this->financing])
        ->set('actionType', 'approve')
        ->set('note', 'Looks good')
        ->call('submitAction')
        ->assertHasNoErrors();

    expect($this->financing->fresh()->status)->toBe(FinancingStatus::Verified);
});
