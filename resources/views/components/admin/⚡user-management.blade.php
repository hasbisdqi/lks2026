<?php

use Livewire\Attributes\Validate;
use Livewire\Attributes\Layout;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends \Livewire\Component {
    use WithPagination;

    public ?User $editingUser = null;
    
    #[Validate('required|string|exists:roles,name')]
    public string $selectedRole = '';

    public bool $showRoleModal = false;

    public function with(): array
    {
        return [
            'users' => User::with('roles')->latest()->paginate(10),
            'roles' => Role::all(),
        ];
    }

    public function editRole(User $user)
    {
        $this->editingUser = $user;
        $this->selectedRole = $user->roles->first()?->name ?? '';
        $this->showRoleModal = true;
    }

    public function saveRole()
    {
        $this->validate();

        if ($this->editingUser->id === Auth::id() && $this->selectedRole !== 'Admin') {
            session()->flash('error', 'Anda tidak dapat mengubah role Admin Anda sendiri.');
            $this->showRoleModal = false;
            return;
        }

        $this->editingUser->syncRoles([$this->selectedRole]);

        session()->flash('status', 'Role pengguna berhasil diperbarui.');
        $this->showRoleModal = false;
        $this->editingUser = null;
    }
}
?>

<div>
    <div class="space-y-6">
        <div>
            <flux:heading size="xl">Manajemen Pengguna</flux:heading>
            <flux:text>Kelola pengguna aplikasi dan hak aksesnya.</flux:text>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle">{{ session('status') }}</flux:callout>
        @endif
        @if (session('error'))
            <flux:callout variant="danger" icon="exclamation-triangle">{{ session('error') }}</flux:callout>
        @endif

        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden text-sm">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-6 py-3 text-left font-medium text-zinc-900 dark:text-white">Nama</th>
                        <th class="px-6 py-3 text-left font-medium text-zinc-900 dark:text-white">Email</th>
                        <th class="px-6 py-3 text-left font-medium text-zinc-900 dark:text-white">Role</th>
                        <th class="px-6 py-3 text-left font-medium text-zinc-900 dark:text-white">Terdaftar</th>
                        <th class="px-6 py-3 text-right font-medium text-zinc-900 dark:text-white">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach ($users as $user)
                        <tr wire:key="{{ $user->id }}">
                            <td class="px-6 py-4 font-medium">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-zinc-500">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                @foreach($user->roles as $role)
                                    <flux:badge size="sm">{{ $role->name }}</flux:badge>
                                @endforeach
                            </td>
                            <td class="px-6 py-4 text-zinc-500">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <flux:button variant="ghost" size="sm" icon="pencil" wire:click="editRole({{ $user->id }})">Ubah Role</flux:button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>

        <!-- Edit Role Modal -->
        <flux:modal wire:model="showRoleModal" class="md:w-[500px]">
            <form wire:submit="saveRole">
                <flux:heading size="lg" class="mb-4">Ubah Role Pengguna</flux:heading>
                
                @if($editingUser)
                    <div class="mb-4 p-3 bg-zinc-50 dark:bg-zinc-800 rounded-lg">
                        <div class="font-medium">{{ $editingUser->name }}</div>
                        <div class="text-sm text-zinc-500">{{ $editingUser->email }}</div>
                    </div>
                @endif

                <div class="space-y-4 py-2">
                    <flux:field>
                        <flux:label>Pilih Role</flux:label>
                        <flux:select wire:model="selectedRole">
                            @foreach ($roles as $role)
                                <flux:select.option value="{{ $role->name }}">{{ $role->name }}</flux:select.option>
                            @endforeach
                        </flux:select>
                        <flux:error name="selectedRole" />
                    </flux:field>
                </div>

                <div class="flex gap-2 justify-end mt-6">
                    <flux:button variant="ghost" wire:click="$set('showRoleModal', false)">Batal</flux:button>
                    <flux:button variant="primary" type="submit">Simpan Perubahan</flux:button>
                </div>
            </form>
        </flux:modal>
    </div>
</div>