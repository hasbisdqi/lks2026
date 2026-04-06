<?php

use App\Models\Financing;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->user->assignRole('UMKM');

    $this->financing = Financing::factory()->create([
        'user_id' => $this->user->id,
    ]);
});

it('can view the document upload page', function () {
    $this->actingAs($this->user)
        ->get("/financings/{$this->financing->id}/documents")
        ->assertSuccessful()
        ->assertSee('Upload Dokumen');
});

it('can upload a document', function () {
    Storage::fake('local');
    $file = UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf');

    Livewire::actingAs($this->user)
        ->test('umkm.document-upload', ['financing' => $this->financing])
        ->set('type', 'KTP')
        ->set('file', $file)
        ->call('upload')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('financing_documents', [
        'financing_id' => $this->financing->id,
        'type' => 'KTP',
        'original_name' => 'document.pdf',
    ]);
});

it('aborts when viewing other users financing', function () {
    $otherUser = User::factory()->create();

    $this->actingAs($otherUser)
        ->get("/financings/{$this->financing->id}/documents")
        ->assertForbidden();
});
