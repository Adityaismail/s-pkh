<?php

namespace App\Services;

class AppSettings
{
    public function get(string $key, mixed $default = null): mixed
    {
        // Tahap 15 (M13): baca dulu dari tabel pengaturan_aplikasi (dengan cache),
        // lalu fallback ke config. Untuk sekarang hanya config.
        return config("s-pkh.{$key}", $default);
    }

    public function appName(): string
    {
        return (string) $this->get('app_name');
    }

    public function shortName(): string
    {
        return (string) $this->get('short_name');
    }

    public function istilah(string $key): string
    {
        return (string) $this->get("istilah.{$key}", $key);
    }
}