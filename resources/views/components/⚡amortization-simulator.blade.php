<?php

use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use App\Services\AmortizationService;

new #[Layout('layouts.app')] class extends \Livewire\Component {
    #[Validate('required|numeric|min:1000000')]
    public float $amount = 10000000;

    #[Validate('required|numeric|min:0.1|max:100')]
    public float $interestRate = 12.0;

    #[Validate('required|integer|min:3|max:120')]
    public int $tenor = 12;

    public array $result = [];

    public function mount()
    {
        $this->calculate();
    }

    public function updated($property)
    {
        $this->calculate();
    }

    public function calculate()
    {
        $this->validate();
        $service = app(AmortizationService::class);
        $this->result = $service->calculate($this->amount, $this->interestRate, $this->tenor);
    }
}
?>

<div>
    <div class="space-y-6">
        <div>
            <flux:heading size="xl">Simulasi Pembiayaan</flux:heading>
            <flux:text>Simulasikan angsuran pembiayaan sebelum mengajukan.</flux:text>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kalkulator Form -->
            <div class="lg:col-span-1 border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6 h-fit sticky top-20">
                <flux:heading size="lg" class="mb-4">Kalkulator</flux:heading>
                <form wire:submit.prevent="calculate" class="space-y-4">
                    <flux:field>
                        <flux:label>Plafon Pembiayaan (Rp)</flux:label>
                        <flux:input type="number" wire:model.live.debounce.500ms="amount" />
                        <flux:error name="amount" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Bunga Tahunan (%)</flux:label>
                        <flux:input type="number" step="0.1" wire:model.live.debounce.500ms="interestRate" />
                        <flux:error name="interestRate" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Tenor (Bulan)</flux:label>
                        <flux:input type="number" wire:model.live.debounce.500ms="tenor" />
                        <flux:error name="tenor" />
                    </flux:field>
                </form>

                @if(!empty($result))
                    <div class="mt-8 p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg border border-indigo-100 dark:border-indigo-800">
                        <div class="text-sm text-indigo-600 dark:text-indigo-400 font-medium mb-1">Angsuran per Bulan</div>
                        <div class="text-2xl font-bold text-indigo-900 dark:text-indigo-300">
                            Rp {{ number_format($result['monthly_payment'], 0, ',', '.') }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Hasil Simulasi -->
            <div class="lg:col-span-2 border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl overflow-hidden">
                @if(empty($result))
                    <div class="p-8 text-center text-zinc-500">Silakan isi kalkulator untuk melihat tabel angsuran.</div>
                @else
                    <div class="grid grid-cols-2 gap-4 p-6 border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                        <div>
                            <div class="text-sm text-zinc-500">Total Pokok + Bunga</div>
                            <div class="font-medium text-lg text-zinc-900 dark:text-white">Rp {{ number_format($result['total_payment'], 0, ',', '.') }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-zinc-500">Total Bunga</div>
                            <div class="font-medium text-lg text-zinc-900 dark:text-white">Rp {{ number_format($result['total_interest'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="overflow-x-auto text-sm">
                        <table class="w-full text-right">
                            <thead>
                                <tr class="bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700">
                                    <th class="p-4 text-center font-medium text-zinc-900 dark:text-gray-100">Bulan</th>
                                    <th class="p-4 font-medium text-zinc-900 dark:text-gray-100">Angsuran</th>
                                    <th class="p-4 font-medium text-zinc-900 dark:text-gray-100">Pokok</th>
                                    <th class="p-4 font-medium text-zinc-900 dark:text-gray-100">Bunga</th>
                                    <th class="p-4 font-medium text-zinc-900 dark:text-gray-100">Sisa Saldo</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                                @foreach($result['table'] as $row)
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                        <td class="p-4 text-center">{{ $row['month'] }}</td>
                                        <td class="p-4">Rp {{ number_format($row['payment'], 0, ',', '.') }}</td>
                                        <td class="p-4 text-indigo-600 dark:text-indigo-400">Rp {{ number_format($row['principal'], 0, ',', '.') }}</td>
                                        <td class="p-4 text-rose-600 dark:text-rose-400">Rp {{ number_format($row['interest'], 0, ',', '.') }}</td>
                                        <td class="p-4 font-medium">Rp {{ number_format($row['balance'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>