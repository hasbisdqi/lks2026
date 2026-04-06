<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4">
        @if (auth()->user()->hasRole('UMKM'))
            <livewire:dashboard.umkm-dashboard />
        @elseif (auth()->user()->hasRole('Admin'))
            <livewire:dashboard.admin-dashboard />
        @else
            <div class="p-8 border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl">
                 <flux:heading size="xl">Selamat Datang, {{ auth()->user()->name }}</flux:heading>
                 <flux:text class="mt-2 text-zinc-500">
                     Anda masuk sebagai <strong class="text-zinc-900 dark:text-zinc-100">{{ auth()->user()->roles->pluck('name')->implode(', ') }}</strong>.
                     Periksa menu navigasi di sebelah kiri untuk melihat tugas Anda.
                 </flux:text>
                 <div class="mt-6">
                     <flux:button :href="route('approval.list')" wire:navigate variant="primary" icon="clipboard-document-check">Lihat Daftar Review</flux:button>
                 </div>
            </div>
        @endif
    </div>
</x-layouts::app>
