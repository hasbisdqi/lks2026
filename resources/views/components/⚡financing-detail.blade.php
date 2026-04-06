<?php

use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use App\Models\Financing;
use App\Enums\FinancingStatus;

new class extends \Livewire\Component {
    public Financing $financing;

    #[Validate('required|string|max:500')]
    public string $note = '';

    public bool $showActionModal = false;
    public string $actionType = ''; // 'approve' or 'reject'

    public function mount(Financing $financing)
    {
        $this->financing = $financing->load(['user.umkmProfile', 'documents', 'histories.user']);

        $user = Auth::user();
        if (!$user->hasRole(['Verifikator', 'Analis', 'Approver', 'Admin']) && $user->id !== $financing->user_id) {
            abort(403);
        }
    }

    public function openAction(string $type)
    {
        $this->actionType = $type;
        $this->showActionModal = true;
    }

    public function submitAction()
    {
        $this->validate();
        
        $user = Auth::user();
        $newStatus = null;

        if ($this->actionType === 'reject') {
            $newStatus = FinancingStatus::Rejected;
            $this->financing->rejection_reason = $this->note;
        } else {
            if ($user->hasRole('Verifikator')) {
                $newStatus = FinancingStatus::Verified;
            } elseif ($user->hasRole('Analis')) {
                $newStatus = FinancingStatus::Analyzed;
            } elseif ($user->hasRole('Approver')) {
                $newStatus = FinancingStatus::Approved;
            }
        }

        if ($newStatus) {
            $this->financing->status = $newStatus;
            $this->financing->save();

            $this->financing->histories()->create([
                'user_id' => $user->id,
                'action' => $newStatus->value,
                'note' => $this->note,
            ]);

            session()->flash('status', "Pengajuan berhasil diproses menjadi {$newStatus->label()}.");
            $this->redirectRoute('approval.list', navigate: true);
        }
    }

    public function getCanApproveProperty()
    {
        $user = Auth::user();
        if ($user->hasRole('Verifikator') && $this->financing->status === FinancingStatus::Submitted) return true;
        if ($user->hasRole('Analis') && $this->financing->status === FinancingStatus::Verified) return true;
        if ($user->hasRole('Approver') && $this->financing->status === FinancingStatus::Analyzed) return true;
        
        return false;
    }
}
?>

<div>
    <div class="max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl">Detail Pengajuan: {{ $financing->nomor_pengajuan }}</flux:heading>
                <div class="mt-2 flex items-center gap-2">
                    <flux:badge color="{{ $financing->status->color() }}">{{ $financing->status->label() }}</flux:badge>
                    <span class="text-sm text-zinc-500">Diajukan pada {{ $financing->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>
            <div>
                @php $backRoute = Auth::user()->hasRole('UMKM') ? route('umkm.financing.list') : route('approval.list'); @endphp
                <flux:button variant="ghost" :href="$backRoute" wire:navigate icon="arrow-left">Kembali</flux:button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Profil UMKM -->
            <div class="border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6">
                <flux:heading size="lg" class="mb-4">Profil Usaha</flux:heading>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-zinc-500">Nama Usaha</dt>
                        <dd class="font-medium">{{ $financing->user->umkmProfile->nama_usaha ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Jenis Usaha</dt>
                        <dd class="font-medium">{{ $financing->user->umkmProfile->jenis_usaha ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Omzet per Bulan</dt>
                        <dd class="font-medium">Rp {{ number_format($financing->user->umkmProfile->omzet ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Alamat</dt>
                        <dd class="font-medium">{{ $financing->user->umkmProfile->alamat ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Detail Pembiayaan -->
            <div class="border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6">
                <flux:heading size="lg" class="mb-4">Detail Pengajuan</flux:heading>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-zinc-500">Plafon Diminta</dt>
                        <dd class="font-medium">Rp {{ number_format($financing->amount, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Tenor</dt>
                        <dd class="font-medium">{{ $financing->tenor }} Bulan</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Tujuan Penggunaan</dt>
                        <dd class="font-medium mt-1">{{ $financing->purpose }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Dokumen -->
            <div class="border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6 md:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <flux:heading size="lg">Dokumen Terlampir</flux:heading>
                    @if (Auth::user()->id === $financing->user_id && in_array($financing->status->value, ['submitted']))
                        <flux:button variant="subtle" size="sm" :href="route('umkm.financing.documents', $financing->id)" wire:navigate>Kelola Dokumen</flux:button>
                    @endif
                </div>

                @if ($financing->documents->isEmpty())
                    <div class="text-zinc-500 text-sm">Belum ada dokumen yang dilampirkan.</div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach ($financing->documents as $doc)
                            <div class="flex items-center gap-3 p-3 border border-zinc-200 dark:border-zinc-700 rounded-lg">
                                <flux:icon.document-text class="w-8 h-8 text-zinc-400" />
                                <div class="truncate text-sm">
                                    <div class="font-medium truncate">{{ $doc->type->label() }}</div>
                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="text-blue-600 hover:underline truncate inline-block w-full" title="Lihat dokumen ({{ $doc->original_name }})">Lihat Dokumen</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Riwayat -->
            <div class="border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 rounded-xl p-6 md:col-span-2">
                <flux:heading size="lg" class="mb-4">Riwayat Proses</flux:heading>
                
                @if ($financing->rejection_reason)
                    <flux:callout variant="danger" icon="exclamation-triangle" class="mb-6">
                        <strong>Alasan Penolakan:</strong> {{ $financing->rejection_reason }}
                    </flux:callout>
                @endif

                <div class="relative border-l border-zinc-200 dark:border-zinc-700 ml-3 space-y-6">
                    @foreach ($financing->histories as $history)
                        <div class="relative pl-6">
                            <div class="absolute -left-1.5 top-1.5 h-3 w-3 rounded-full bg-zinc-300 dark:bg-zinc-600 border-2 border-white dark:border-zinc-900"></div>
                            <div class="text-sm">
                                <div class="font-medium">{{ ucfirst($history->action) }}</div>
                                <div class="text-zinc-500 text-xs">{{ $history->created_at->format('d M Y H:i') }} oleh {{ $history->user->name }}</div>
                                @if ($history->note)
                                    <div class="mt-2 p-3 bg-zinc-50 dark:bg-zinc-800 rounded text-zinc-700 dark:text-zinc-300">{{ $history->note }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if ($this->canApprove)
            <div class="flex justify-end gap-3 pt-4">
                <flux:button variant="danger" wire:click="openAction('reject')">Tolak Pengajuan</flux:button>
                <flux:button variant="primary" wire:click="openAction('approve')">Setujui & Lanjutkan</flux:button>
            </div>
        @endif

        <!-- Action Modal -->
        <flux:modal wire:model="showActionModal" class="md:w-[500px]">
            <form wire:submit="submitAction">
                <flux:heading size="lg">
                    {{ $actionType === 'approve' ? 'Setujui Pengajuan' : 'Tolak Pengajuan' }}
                </flux:heading>
                
                <div class="space-y-4 py-4">
                    <flux:field>
                        <flux:label>Catatan (Opsional, Wajib jika ditolak)</flux:label>
                        <flux:textarea wire:model="note" rows="3" placeholder="Berikan catatan review Anda..." />
                        <flux:error name="note" />
                    </flux:field>
                </div>

                <div class="flex gap-2 justify-end">
                    <flux:button variant="ghost" wire:click="$set('showActionModal', false)">Batal</flux:button>
                    <flux:button variant="{{ $actionType === 'approve' ? 'primary' : 'danger' }}" type="submit">
                        Konfirmasi {{ $actionType === 'approve' ? 'Persetujuan' : 'Penolakan' }}
                    </flux:button>
                </div>
            </form>
        </flux:modal>
    </div>
</div>