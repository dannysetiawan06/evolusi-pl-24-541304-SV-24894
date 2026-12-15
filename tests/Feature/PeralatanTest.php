<?php

namespace Tests\Feature;

use App\Models\Peralatan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeralatanTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_peralatan(): void
    {
        Peralatan::create([
            'kode_alat' => 'LAB-OSC-001',
            'nama_alat' => 'Osiloskop Digital 100MHz',
            'kategori' => 'Elektronika',
            'jumlah' => 4,
            'kondisi' => 'baik',
            'lokasi' => 'Lab Sistem Tertanam',
        ]);

        $response = $this->getJson('/peralatan');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'intentional_failure_check')
            ->assertJsonCount(1, 'data');
    }

    public function test_can_create_peralatan(): void
    {
        $payload = [
            'kode_alat' => 'LAB-NET-002',
            'nama_alat' => 'MikroTik RouterBoard RB750Gr3',
            'kategori' => 'Jaringan',
            'jumlah' => 6,
            'kondisi' => 'baik',
            'lokasi' => 'Lab Jaringan Komputer',
        ];

        $response = $this->postJson('/peralatan', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.kode_alat', 'LAB-NET-002');

        $this->assertDatabaseHas('peralatans', ['kode_alat' => 'LAB-NET-002']);
    }

    public function test_can_update_and_delete_peralatan(): void
    {
        $alat = Peralatan::create([
            'kode_alat' => 'LAB-SEN-003',
            'nama_alat' => 'Multimeter Digital Fluke',
            'kategori' => 'Instrumentasi',
            'jumlah' => 3,
            'kondisi' => 'baik',
            'lokasi' => 'Lab Elektronika',
        ]);

        $this->putJson("/peralatan/{$alat->id}", ['kondisi' => 'perlu_kalibrasi'])
            ->assertStatus(200)
            ->assertJsonPath('data.kondisi', 'perlu_kalibrasi');

        $this->deleteJson("/peralatan/{$alat->id}")
            ->assertStatus(200)
            ->assertJsonPath('status', 'deleted');

        $this->assertDatabaseMissing('peralatans', ['id' => $alat->id]);
    }
}
