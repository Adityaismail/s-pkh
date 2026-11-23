<div class="space-y-4">
    <div class="flex items-center justify-between gap-4">
        <flux:heading size="xl">Pengguna</flux:heading>
        <flux:button variant="primary" icon="plus" :href="route('pengguna.tambah')" wire:navigate>
            Tambah Pengguna
        </flux:button>
    </div>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" :heading="session('status')" />
    @endif
    @if (session('error'))
        <flux:callout variant="danger" icon="exclamation-triangle" :heading="session('error')" />
    @endif

    <flux:input wire:model.live.debounce.300ms="cari" placeholder="Cari nama atau email..." icon="magnifying-glass" />

    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800">
                <tr>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Role</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr class="border-t border-zinc-200 dark:border-zinc-700" wire:key="user-{{ $u->id }}">
                        <td class="px-4 py-2">{{ $u->name }}</td>
                        <td class="px-4 py-2">{{ $u->email }}</td>
                        <td class="px-4 py-2">{{ $u->role->label() }}</td>
                        <td class="px-4 py-2">
                            <flux:badge :color="$u->is_active ? 'green' : 'zinc'" size="sm">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </flux:badge>
                        </td>
                        <td class="px-4 py-2 text-right space-x-2">
                            <flux:button size="sm" :href="route('pengguna.ubah', $u)" wire:navigate>Ubah</flux:button>
                            <flux:button size="sm"
                                wire:click="toggleAktif({{ $u->id }})"
                                wire:confirm="{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }} pengguna ini?">
                                {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </flux:button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-zinc-500">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</div>