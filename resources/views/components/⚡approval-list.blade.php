<?php

use App\Models\Financing;
use App\Enums\FinancingStatus;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

new class extends \Livewire\Component {
    use WithPagination;

    public function with(): array
    {
        $user = Auth::user();
        $query = Financing::with('user.umkmProfile');

        if ($user->hasRole('Verifikator')) {
            $query->where('status', FinancingStatus::Submitted);
        } elseif ($user->hasRole('Analis')) {
            $query->where('status', FinancingStatus::Verified);
        } elseif ($user->hasRole('Approver')) {
            $query->where('status', FinancingStatus::Analyzed);
        } else {
            $query->whereRaw('1 = 0'); 
        }

        return [
            'financings' => $query->latest('updated_at')->paginate(10),
        ];
    }
}
?>

<div>
    <div class="space-y-6">
        <div>
            <flux:heading size="xl">Review Pembiayaan</flux:heading>
            <flux:text>Daftar pengajuan yang membutuhkan persetujuan Anda.</flux:text>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle">
                {{ session('status') }}
            </flux:callout>
        @endif

        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden text-sm">
            @if ($financings->isEmpty())
                <div class="p-8 text-center text-zinc-500 dark:text-zinc-400">
                    Tidak ada pengajuan yang perlu di-review.
                </div>
            @else
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-zinc-200 dark:border-zinc-700">
                            <th class="px-6 py-3 text-left font-medium text-zinc-900 dark:text-white">Nomor</th>
                            <th class="px-6 py-3 text-left font-medium text-zinc-900 dark:text-white">UMKM</th>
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
                                <td class="px-6 py-4">
                                    <div class="font-medium text-zinc-900 dark:text-white">{{ $financing->user->umkmProfile->nama_usaha ?? '-' }}</div>
                                    <div class="text-xs text-zinc-500">{{ $financing->user->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-right">Rp {{ number_format($financing->amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-center">{{ $financing->tenor }} bln</td>
                                <td class="px-6 py-4 text-center">
                                    <flux:badge size="sm" color="{{ $financing->status->color() }}">{{ $financing->status->label() }}</flux:badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <flux:button variant="ghost" size="sm" icon="eye" :href="route('financing.detail', $financing->id)" wire:navigate>Review</flux:button>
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