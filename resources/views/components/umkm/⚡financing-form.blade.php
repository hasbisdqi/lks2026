<?php

use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use App\Models\Financing;

new #[Layout('layouts.app')] class extends \Livewire\Component {
    #[Validate('required|numeric|min:1000000|max:1000000000')]
    public float $amount = 0;

    #[Validate('required|integer|min:3|max:60')]
    public int $tenor = 12;

    #[Validate('required|string|min:10')]
    public string $purpose = '';

    public function mount()
    {
        // UMKM must have a profile before applying
        if (! Auth::user()->umkmProfile) {
            session()->flash('error', 'Silakan lengkapi Profil UMKM Anda sebelum mengajukan pembiayaan.');
            $this->redirectRoute('umkm.profile', navigate: true);
        }
    }

    public function save()
    {
        $validated = $this->validate();

        $financing = Auth::user()->financings()->create([
            'amount' => $this->amount,
            'tenor' => $this->tenor,
            'purpose' => $this->purpose,
            'status' => 'submitted',
        ]);

        $financing->histories()->create([
            'user_id' => Auth::id(),
            'action' => 'submitted',
            'note' => 'Pengajuan pembiayaan baru',
        ]);

        session()->flash('status', 'Pengajuan pembiayaan berhasil disubmit.');

        $this->redirectRoute('umkm.financing.list', navigate: true);
    }
}
?>

<div>
    <div class="max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Pengajuan Pembiayaan</flux:heading>
                <flux:text>Isi form berikut untuk mengajukan pembiayaan usaha Anda.</flux:text>
            </div>
            <flux:button variant="ghost" :href="route('umkm.financing.list')" wire:navigate icon="arrow-left">Kembali</flux:button>
        </div>

        <form wire:submit="save" class="space-y-6">
            <flux:field>
                <flux:label>Plafon (Rp)</flux:label>
                <flux:input type="number" wire:model="amount" placeholder="Minimal 1.000.000" />
                <flux:error name="amount" />
            </flux:field>

            <flux:field>
                <flux:label>Tenor (Bulan)</flux:label>
                <flux:input type="number" wire:model="tenor" placeholder="3 - 60 bulan" />
                <flux:error name="tenor" />
            </flux:field>

            <flux:field>
                <flux:label>Tujuan Penggunaan Dana</flux:label>
                <flux:textarea wire:model="purpose" placeholder="Gambarkan dengan jelas tujuan penggunaan dana..." rows="4" />
                <flux:error name="purpose" />
            </flux:field>

            <div class="flex justify-end">
                <flux:button variant="primary" type="submit">Submit Pengajuan</flux:button>
            </div>
        </form>
    </div>
</div>