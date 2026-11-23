<div class="max-w-3xl space-y-6">
    <flux:heading size="xl">Profil Desa</flux:heading>

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" :heading="session('status')" />
    @endif

    @if ($provinsiList->isEmpty())
        <flux:callout variant="warning" icon="exclamation-triangle"
            heading="Data wilayah belum diimpor. Jalankan: php artisan wilayah:import database/data/wilayah.csv" />
    @endif

    @if (! $bisaUbah)
        <flux:callout icon="information-circle" heading="Anda hanya dapat melihat data ini. Perubahan dilakukan oleh Admin." />

        @if ($profil)
            <dl class="grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                @foreach ([
                    'Desa' => $profil->nama_desa,
                    'Kecamatan' => $profil->kecamatan,
                    'Kabupaten/Kota' => $profil->kabupaten,
                    'Provinsi' => $profil->provinsi,
                    'Kode pos' => $profil->kode_pos,
                    'Alamat kantor' => $profil->alamat_kantor,
                    'Telepon' => $profil->telepon,
                    'Email' => $profil->email,
                    'Kepala Desa' => $profil->nama_kades.($profil->nip_kades ? ' ('.$profil->nip_kades.')' : ''),
                    'Kasi Kesejahteraan' => $profil->nama_kasi_kesra.($profil->nip_kasi_kesra ? ' ('.$profil->nip_kasi_kesra.')' : ''),
                ] as $label => $nilai)
                    <div>
                        <dt class="text-zinc-500">{{ $label }}</dt>
                        <dd class="font-medium">{{ $nilai ?: '-' }}</dd>
                    </div>
                @endforeach
            </dl>
            @if ($profil->logo_url)
                <img src="{{ $profil->logo_url }}" alt="Logo desa" class="h-20 w-20 object-contain">
            @endif
        @else
            <p class="text-sm text-zinc-500">Profil desa belum diisi.</p>
        @endif
    @else
        <form wire:submit="save" class="space-y-8">
            <section class="space-y-4">
                <flux:heading size="lg">Wilayah</flux:heading>

                <flux:select wire:model.live="kode_provinsi" label="Provinsi" placeholder="Pilih provinsi">
                    @foreach ($provinsiList as $w)
                        <flux:select.option :value="$w->kode">{{ $w->nama }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model.live="kode_kabkota" label="Kabupaten/Kota" placeholder="Pilih kabupaten/kota">
                    @foreach ($kabkotaList as $w)
                        <flux:select.option :value="$w->kode">{{ $w->nama }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model.live="kode_kecamatan" label="Kecamatan" placeholder="Pilih kecamatan">
                    @foreach ($kecamatanList as $w)
                        <flux:select.option :value="$w->kode">{{ $w->nama }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model.live="kode_desa" label="Desa/Kelurahan" placeholder="Pilih desa/kelurahan">
                    @foreach ($desaList as $w)
                        <flux:select.option :value="$w->kode">{{ $w->nama }}</flux:select.option>
                    @endforeach
                </flux:select>
            </section>

            <section class="space-y-4">
                <flux:heading size="lg">Kantor Desa</flux:heading>
                <flux:textarea wire:model="alamat_kantor" label="Alamat kantor" rows="2" />
                <div class="grid gap-4 sm:grid-cols-3">
                    <flux:input wire:model="kode_pos" label="Kode pos" />
                    <flux:input wire:model="telepon" label="Telepon" />
                    <flux:input wire:model="email" type="email" label="Email" />
                </div>
            </section>

            <section class="space-y-4">
                <flux:heading size="lg">Pejabat</flux:heading>
                <div class="grid gap-4 sm:grid-cols-2">
                    <flux:input wire:model="nama_kades" label="Nama Kepala Desa" />
                    <flux:input wire:model="nip_kades" label="NIP/NIAP Kepala Desa" />
                    <flux:input wire:model="nama_kasi_kesra" label="Nama Kasi Kesejahteraan" />
                    <flux:input wire:model="nip_kasi_kesra" label="NIP/NIAP Kasi Kesejahteraan" />
                </div>
            </section>

            <section class="space-y-4">
                <flux:heading size="lg">Logo</flux:heading>

                @if ($logo)
                    <img src="{{ $logo->temporaryUrl() }}" alt="Pratinjau logo" class="h-20 w-20 object-contain">
                @elseif ($profil?->logo_url && ! $hapus_logo)
                    <img src="{{ $profil->logo_url }}" alt="Logo desa" class="h-20 w-20 object-contain">
                @endif

                <flux:input type="file" wire:model="logo" label="Logo (PNG atau JPG, maksimal 2 MB)" />

                @if ($profil?->logo_path)
                    <flux:checkbox wire:model.live="hapus_logo" label="Hapus logo saat ini" />
                @endif
            </section>

            <flux:button type="submit" variant="primary">Simpan</flux:button>
        </form>
    @endif
</div>