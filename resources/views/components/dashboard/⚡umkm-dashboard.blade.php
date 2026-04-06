<?php

use Illuminate\Support\Facades\Auth;
use App\Models\Financing;
use App\Enums\FinancingStatus;

new class extends \Livewire\Component {
    public function with(): array
    {
        $user = Auth::user();

        $stats = [
            'total' => $user->financings()->count(),
            'approved' => $user->financings()->where('status', FinancingStatus::Approved)->count(),
            'rejected' => $user->financings()->where('status', FinancingStatus::Rejected)->count(),
        ];

        return [
            'stats' => $stats,
            'recentFinancings' => $user->financings()->latest()->take(5)->get(),
            'hasProfile' => $user->umkmProfile !== null
        ];
    }
}
?>

<div class="space-y-6">
    <flux:heading size="xl">Dashboard UMKM</flux:heading>

    @if (!$hasProfile)
        <flux:callout variant="warning" icon="exclamation-triangle">
            Anda belum melengkapi Profil UMKM. Harap <a href="{{ route('umkm.profile') }}" wire:navigate class="underline">lengkapi profil Anda</a> untuk dapat mengajukan pembiayaan.
        </flux:callout>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6">
            <div class="text-zinc-500 text-sm mb-1">Total Pengajuan</div>
            <div class="text-2xl font-bold">{{ $stats['total'] }}</div>
        </div>
        <div class="border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6">
            <div class="text-zinc-500 text-sm mb-1">Disetujui</div>
            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['approved'] }}</div>
        </div>
        <div class="border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6">
            <div class="text-zinc-500 text-sm mb-1">Ditolak</div>
            <div class="text-2xl font-bold text-rose-600 dark:text-rose-400">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    <div class="border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <flux:heading size="lg">Pengajuan Terbaru</flux:heading>
            <flux:button variant="ghost" size="sm" :href="route('umkm.financing.list')" wire:navigate>Lihat Semua</flux:button>
        </div>

        @if ($recentFinancings->isEmpty())
            <div class="text-zinc-500 text-sm py-4 border-t border-zinc-100 dark:border-zinc-800">
                Belum ada pengajuan.
            </div>
        @else
            <div class="space-y-4">
                @foreach ($recentFinancings as $financing)
                    <div class="flex items-center justify-between py-3 border-t border-zinc-100 dark:border-zinc-800">
                        <div>
                            <div class="font-medium text-sm">{{ $financing->nomor_pengajuan }}</div>
                            <div class="text-xs text-zinc-500">{{ $financing->created_at->format('d M Y') }} - Rp {{ number_format($financing->amount, 0, ',', '.') }}</div>
                        </div>
                        <flux:badge size="sm" color="{{ $financing->status->color() }}">{{ $financing->status->label() }}</flux:badge>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>