<?php

use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;

new class extends \Livewire\Component {
    #[Validate('required|string|max:255')]
    public string $nama_usaha = '';

    #[Validate('required|string')]
    public string $alamat = '';

    #[Validate('required|string|max:255')]
    public string $jenis_usaha = '';

    #[Validate('required|numeric|min:0')]
    public float $omzet = 0;

    public function mount()
    {
        $profile = Auth::user()->umkmProfile;
        if ($profile) {
            $this->nama_usaha = $profile->nama_usaha;
            $this->alamat = $profile->alamat;
            $this->jenis_usaha = $profile->jenis_usaha;
            $this->omzet = (float) $profile->omzet;
        }
    }

    public function save()
    {
        $validated = $this->validate();

        Auth::user()->umkmProfile()->updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        session()->flash('status', 'Profil UMKM berhasil disimpan.');
    }
}
?>

<div>
    <div class="max-w-3xl space-y-6">
        <flux:heading size="xl">Profil UMKM</flux:heading>
        <flux:text>Silakan lengkapi data profil usaha Anda di bawah ini.</flux:text>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle" class="mb-4">
                {{ session('status') }}
            </flux:callout>
        @endif

        <form wire:submit="save" class="space-y-6">
            <flux:field>
                <flux:label>Nama Usaha</flux:label>
                <flux:input wire:model="nama_usaha" />
                <flux:error name="nama_usaha" />
            </flux:field>

            <flux:field>
                <flux:label>Alamat Usaha</flux:label>
                <flux:textarea wire:model="alamat" />
                <flux:error name="alamat" />
            </flux:field>

            <flux:field>
                <flux:label>Jenis Usaha (misal: Kuliner, Jasa, dll)</flux:label>
                <flux:input wire:model="jenis_usaha" />
                <flux:error name="jenis_usaha" />
            </flux:field>

            <flux:field>
                <flux:label>Omzet per Bulan (Rp)</flux:label>
                <flux:input type="number" wire:model="omzet" placeholder="Contoh: 10000000" />
                <flux:error name="omzet" />
            </flux:field>

            <div class="flex justify-end">
                <flux:button variant="primary" type="submit">Simpan Profil</flux:button>
            </div>
        </form>
    </div>
</div>