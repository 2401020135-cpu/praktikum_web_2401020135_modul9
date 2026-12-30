<?php

namespace Database\Seeders;

use App\Models\Dokumen;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class DokumenSeeder extends Seeder
{
    public function run(): void
    {
        $akademik    = Kategori::where('nama', 'Akademik')->firstOrFail();
        $operasional = Kategori::where('nama', 'Operasional')->firstOrFail();

        Dokumen::firstOrCreate(
            ['nomor' => 'DK001'],
            ['judul' => 'Panduan Praktikum', 'kategori_id' => $akademik->id]
        );
        Dokumen::firstOrCreate(
        ['nomor' => 'DK002'],
        ['judul' => 'SOP Laboratorium', 'kategori_id' => $operasional->id]
        );
    }
}