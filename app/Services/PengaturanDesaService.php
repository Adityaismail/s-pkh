<?php

namespace App\Services;

use App\Models\PengaturanDesa;
use App\Models\Wilayah;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PengaturanDesaService
{
    public function simpan(array $data, ?UploadedFile $logo = null, bool $hapusLogo = false): PengaturanDesa
    {
        // Rantai wilayah diturunkan dari kode desa, jadi pasti konsisten
        $kodeDesa = $data['kode_desa'];
        $kode = [
            'provinsi' => substr($kodeDesa, 0, 2),
            'kabkota' => substr($kodeDesa, 0, 4),
            'kecamatan' => substr($kodeDesa, 0, 6),
            'desa' => $kodeDesa,
        ];

        $nama = Wilayah::whereIn('kode', array_values($kode))->pluck('nama', 'kode');

        if ($nama->count() < 4) {
            throw ValidationException::withMessages([
                'kode_desa' => 'Data wilayah induk belum lengkap. Impor ulang data wilayah terlebih dahulu.',
            ]);
        }

        return DB::transaction(function () use ($data, $kode, $nama, $logo, $hapusLogo) {
            $profil = PengaturanDesa::ambil() ?? new PengaturanDesa;
            $logoLama = $profil->logo_path;

            $profil->fill([
                'kode_provinsi' => $kode['provinsi'],
                'kode_kabkota' => $kode['kabkota'],
                'kode_kecamatan' => $kode['kecamatan'],
                'kode_desa' => $kode['desa'],
                'provinsi' => $nama[$kode['provinsi']],
                'kabupaten' => $nama[$kode['kabkota']],
                'kecamatan' => $nama[$kode['kecamatan']],
                'nama_desa' => $nama[$kode['desa']],
                'kode_pos' => $data['kode_pos'] ?: null,
                'alamat_kantor' => $data['alamat_kantor'],
                'telepon' => $data['telepon'] ?: null,
                'email' => $data['email'] ?: null,
                'nama_kades' => $data['nama_kades'],
                'nip_kades' => $data['nip_kades'] ?: null,
                'nama_kasi_kesra' => $data['nama_kasi_kesra'],
                'nip_kasi_kesra' => $data['nip_kasi_kesra'] ?: null,
            ]);

            if ($logo) {
                $profil->logo_path = $logo->store('logo', 'public'); // nama berkas diacak
            } elseif ($hapusLogo) {
                $profil->logo_path = null;
            }

            $profil->save();

            if ($logoLama && $logoLama !== $profil->logo_path) {
                Storage::disk('public')->delete($logoLama);
            }

            return $profil;
        });
    }
}