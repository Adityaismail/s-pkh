<div class="max-w-xl space-y-6">
    <flux:heading size="xl">{{ $userId ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</flux:heading>

    <form wire:submit="save" class="space-y-4">
        <flux:input wire:model="name" label="Nama" required />
        <flux:input wire:model="email" type="email" label="Email" required />

        <flux:select wire:model="role" label="Role">
            @foreach ($roles as $r)
                <flux:select.option :value="$r->value">{{ $r->label() }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model="nip" label="NIP/NIAP (opsional)" />

        <flux:input wire:model="password" type="password" viewable
            :label="$userId ? 'Password baru (kosongkan bila tidak diubah)' : 'Password'"
            description="Minimal 10 karakter." />

        <flux:switch wire:model="is_active" label="Akun aktif" />

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">Simpan</flux:button>
            <flux:button :href="route('pengguna.index')" wire:navigate>Batal</flux:button>
        </div>
    </form>
</div>