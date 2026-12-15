<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode_alat' => 'LAB-OSC-001',
                'nama_alat' => 'Osiloskop Digital Rigol DS1054Z',
                'kategori' => 'Elektronika',
                'jumlah' => 5,
                'kondisi' => 'baik',
                'lokasi' => 'Lab Sistem Tertanam',
            ],
            [
                'kode_alat' => 'LAB-NET-002',
                'nama_alat' => 'MikroTik RouterBoard RB750Gr3',
                'kategori' => 'Jaringan',
                'jumlah' => 8,
                'kondisi' => 'baik',
                'lokasi' => 'Lab Jaringan Komputer',
            ],
            [
                'kode_alat' => 'LAB-INS-003',
                'nama_alat' => 'Multimeter Digital Fluke 117',
                'kategori' => 'Instrumentasi',
                'jumlah' => 4,
                'kondisi' => 'perlu_kalibrasi',
                'lokasi' => 'Lab Elektronika Dasar',
            ],
            [
                'kode_alat' => 'LAB-IOT-004',
                'nama_alat' => 'Raspberry Pi 5 Model B 8GB',
                'kategori' => 'IoT & Komputasi',
                'jumlah' => 6,
                'kondisi' => 'baik',
                'lokasi' => 'Lab Rekayasa Perangkat Lunak',
            ],
        ];

        foreach ($items as $item) {
            Peralatan::updateOrCreate(['kode_alat' => $item['kode_alat']], $item);
        }
    }
}
