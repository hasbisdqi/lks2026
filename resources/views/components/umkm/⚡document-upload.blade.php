<?php

use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Financing;
use App\Enums\DocumentType;

new class extends \Livewire\Component {
    use WithFileUploads;

    public Financing $financing;

    #[Validate('required')]
    public string $type = 'KTP';

    #[Validate('required|file|mimes:pdf,jpg,jpeg,png|max:2048')]
    public $file;

    public function mount(Financing $financing)
    {
        if ($financing->user_id !== Auth::id()) {
            abort(403);
        }
        $this->financing = $financing;
    }

    public function upload()
    {
        $this->validate();

        $path = $this->file->store('documents');

        $this->financing->documents()->create([
            'type' => $this->type,
            'file_path' => $path,
            'original_name' => $this->file->getClientOriginalName(),
        ]);

        $this->reset('file');
        session()->flash('status', 'Dokumen berhasil diunggah.');
    }

    public function deleteDocument($id)
    {
        $document = $this->financing->documents()->where('id', $id)->firstOrFail();
        
        Storage::delete($document->file_path);
        $document->delete();

        session()->flash('status', 'Dokumen berhasil dihapus.');
    }

    public function with(): array
    {
        return [
            'documentTypes' => DocumentType::cases(),
            'documents' => $this->financing->documents,
        ];
    }
}
?>

<div>
    <div class="max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Upload Dokumen Pembiayaan</flux:heading>
                <flux:text>Pengajuan: {{ $financing->nomor_pengajuan }}</flux:text>
            </div>
            <flux:button variant="ghost" :href="route('umkm.financing.list')" wire:navigate icon="arrow-left">Kembali</flux:button>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle" class="mb-4">
                {{ session('status') }}
            </flux:callout>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Form Upload -->
            <div class="md:col-span-1 border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6">
                <form wire:submit="upload" class="space-y-4">
                    <flux:field>
                        <flux:label>Jenis Dokumen</flux:label>
                        <flux:select wire:model="type">
                            @foreach ($documentTypes as $docType)
                                <flux:select.option value="{{ $docType->value }}">{{ $docType->label() }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <flux:error name="type" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Pilih File</flux:label>
                        <input type="file" wire:model="file" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 dark:file:bg-zinc-800 dark:file:text-zinc-200" />
                        <flux:error name="file" />
                    </flux:field>
                    
                    <!-- Progress string for debugging -->
                    <div wire:loading wire:target="file" class="text-sm text-blue-500">
                        Uploading...
                    </div>

                    <div class="pt-2">
                        <flux:button variant="primary" type="submit" class="w-full" wire:loading.attr="disabled" wire:target="upload, file">Upload</flux:button>
                    </div>
                </form>
            </div>

            <!-- Daftar Dokumen -->
            <div class="md:col-span-2 border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6">
                <flux:heading size="lg" class="mb-4">Dokumen Terunggah</flux:heading>
                
                @if ($documents->isEmpty())
                    <div class="text-center py-8 text-zinc-500 dark:text-zinc-400 border border-dashed border-zinc-300 dark:border-zinc-700 rounded-xl">
                        Belum ada dokumen yang diunggah.
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($documents as $doc)
                            <div class="flex items-center justify-between p-4 border border-zinc-200 dark:border-zinc-700 rounded-lg">
                                <div class="flex items-center gap-4">
                                    <flux:icon.document-text class="w-8 h-8 text-zinc-400" />
                                    <div>
                                        <div class="font-medium text-zinc-900 dark:text-white">{{ $doc->type->label() }}</div>
                                        <div class="text-sm text-zinc-500">{{ $doc->original_name }}</div>
                                    </div>
                                </div>
                                <flux:button variant="subtle" size="sm" icon="trash" wire:click="deleteDocument({{ $doc->id }})" wire:confirm="Yakin ingin menghapus dokumen ini?">Hapus</flux:button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>