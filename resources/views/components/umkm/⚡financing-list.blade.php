<?php

use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

new class extends \Livewire\Component {
    use WithPagination;

    public function with(): array
    {
        return [
            'financings' => Auth::user()->financings()->latest()->paginate(10),
        ];
    }
}
?>

<div>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Daftar Pembiayaan</flux:heading>
                <flux:text>Riwayat pengajuan pembiayaan Anda.</flux:text>
            </div>
            <flux:button variant="primary" :href="route('umkm.financing.create')" wire:navigate icon="plus">
                Buat Pengajuan
            </flux:button>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle">
                {{ session('status') }}
            </flux:callout>
        @endif

        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden text-sm">
            @if ($financings->isEmpty())
                <div class="p-8 text-center text-zinc-500 dark:text-zinc-400">
                    Belum ada pengajuan pembiayaan.
                </div>
            @else
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-zinc-200 dark:border-zinc-700">
                            <th class="px-6 py-3 text-left font-medium text-zinc-900 dark:text-white">Nomor</th>
                            <th class="px-6 py-3 text-left font-medium text-zinc-900 dark:text-white">Tanggal</th>
                            <th class="px-6 py-3 text-right font-medium text-zinc-900 dark:text-white">Plafon</th>
                            <th class="px-6 py-3 text-center font-medium text-zinc-900 dark:text-white">Tenor</th>
                            <th class="px-6 py-3 text-center font-medium text-zinc-900 dark:text-white">Status</th>
                            <th class="px-6 py-3 text-right font-medium text-zinc-900 dark:text-white">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @foreach ($financings as $financing)
                            <tr wire:key="{{ $financing->id }}">
                                <td class="px-6 py-4">{{ $financing->nomor_pengajuan }}</td>
                                <td class="px-6 py-4">{{ $financing->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-right">Rp {{ number_format($financing->amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center">{{ $financing->tenor }} bln</td>
                                <td class="px-6 py-4 text-center">
                                    <flux:badge size="sm" color="{{ $financing->status->color() }}">{{ $financing->status->label() }}</flux:badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <flux:button variant="ghost" size="sm" icon="eye" :href="route('financing.detail', $financing->id)" wire:navigate>Detail</flux:button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="mt-4">
            {{ $financings->links() }}
        </div>
    </div>
</div>