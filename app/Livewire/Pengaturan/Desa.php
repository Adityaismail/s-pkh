<?php

namespace App\Livewire\Pengaturan;

use App\Enums\LevelWilayah;
use App\Models\PengaturanDesa;
use App\Models\Wilayah;
use App\Services\PengaturanDesaService;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Profil Desa')]
class Desa extends Component
{
    use WithFileUploads;

    public string $kode_provinsi = '';
    public string $kode_kabkota = '';
    public string $kode_kecamatan = '';
    public string $kode_desa = '';

    public string $kode_pos = '';
    public string $alamat_kantor = '';
    public string $telepon = '';
    public string $email = '';
    public string $nama_kades = '';
    public string $nip_kades = '';
    public string $nama_kasi_kesra = '';
    public string $nip_kasi_kesra = '';

    public $logo = null;
    public bool $hapus_logo = false;

    public function mount(): void
    {
        $this->authorize('view', PengaturanDesa::class);

        if ($p = PengaturanDesa::ambil()) {
            foreach ([
                'kode_provinsi', 'kode_kabkota', 'kode_kecamatan', 'kode_desa',
                'kode_pos', 'alamat_kantor', 'telepon', 'email',
                'nama_kades', 'nip_kades', 'nama_kasi_kesra', 'nip_kasi_kesra',
            ] as $field) {
                $this->{$field} = (string) $p->{$field};
            }
        }
    }

    // Pilihan bertingkat: mengganti induk mengosongkan turunannya
    public function updatedKodeProvinsi(): void
    {
        $this->reset('kode_kabkota', 'kode_kecamatan', 'kode_desa');
    }

    public function updatedKodeKabkota(): void
    {
        $this->reset('kode_kecamatan', 'kode_desa');
    }

    public function updatedKodeKecamatan(): void
    {
        $this->reset('kode_desa');
    }

    public function updatedKodeDesa(): void
    {
        if ($this->kode_pos === '' && $this->kode_desa !== '') {
            $this->kode_pos = (string) Wilayah::where('kode', $this->kode_desa)->value('kode_pos');
        }
    }

    public function updatedLogo(): void
    {
        try {
            $this->validateOnly('logo');
        } catch (ValidationException $e) {
            $this->reset('logo');
            throw $e;
        }
    }

    protected function rules(): array
    {
        return [
            'kode_desa' => ['required', Rule::exists('wilayah', 'kode')->where('level', LevelWilayah::Desa->value)],
            'kode_pos' => ['nullable', 'digits:5'],
            'alamat_kantor' => ['required', 'string', 'max:500'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'nama_kades' => ['required', 'string', 'max:255'],
            'nip_kades' => ['nullable', 'string', 'max:30'],
            'nama_kasi_kesra' => ['required', 'string', 'max:255'],
            'nip_kasi_kesra' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ];
    }

    public function save(): void
    {
        $this->authorize('update', PengaturanDesa::class);

        $data = $this->validate();
        unset($data['logo']);

        app(PengaturanDesaService::class)->simpan($data, $this->logo, $this->hapus_logo);

        $this->reset('logo', 'hapus_logo');
        session()->flash('status', 'Profil desa disimpan.');
    }

    public function render()
    {
        return view('livewire.pengaturan.desa', [
            'bisaUbah' => auth()->user()->can('update', PengaturanDesa::class),
            'profil' => PengaturanDesa::ambil(),
            'provinsiList' => Wilayah::level(LevelWilayah::Provinsi)->orderBy('nama')->get(['kode', 'nama']),
            'kabkotaList' => $this->kode_provinsi ? Wilayah::anakDari($this->kode_provinsi)->get(['kode', 'nama']) : collect(),
            'kecamatanList' => $this->kode_kabkota ? Wilayah::anakDari($this->kode_kabkota)->get(['kode', 'nama']) : collect(),
            'desaList' => $this->kode_kecamatan ? Wilayah::anakDari($this->kode_kecamatan)->get(['kode', 'nama']) : collect(),
        ]);
    }
}