<?php

use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create();
    $this->admin->assignRole('Admin');

    $this->umkm = User::factory()->create();
    $this->umkm->assignRole('UMKM');
});

it('allows admin to view user management page', function () {
    $this->actingAs($this->admin)
        ->get('/admin/users')
        ->assertSuccessful()
        ->assertSee('Manajemen Pengguna')
        ->assertSee($this->umkm->name);
});

it('prevents non admin from viewing user management page', function () {
    $this->actingAs($this->umkm)
        ->get('/admin/users')
        ->assertForbidden();
});

it('allows admin to change user role', function () {
    Livewire::actingAs($this->admin)
        ->test('admin.user-management')
        ->call('editRole', $this->umkm->id)
        ->set('selectedRole', 'Verifikator')
        ->call('saveRole')
        ->assertHasNoErrors();

    expect($this->umkm->fresh()->hasRole('Verifikator'))->toBeTrue()
        ->and($this->umkm->fresh()->hasRole('UMKM'))->toBeFalse();
});
