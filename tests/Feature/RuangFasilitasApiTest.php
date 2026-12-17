<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RuangFasilitasApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_crud_master_ruang(): void
    {
        $create = $this->postJson('/api/ruang', [
            'nama_ruang' => 'Ruang Sidang 1',
            'gedung' => 'Gedung D',
        ]);

        $create->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_ruang', 'Ruang Sidang 1');

        $ruangId = $create->json('data.id');

        $this->postJson('/api/ruang', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama_ruang', 'gedung']);

        $this->getJson('/api/ruang?cari=Sidang&gedung=Gedung D')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('total', 1);

        $this->getJson("/api/ruang/{$ruangId}")
            ->assertOk()
            ->assertJsonPath('data.id', $ruangId);

        $this->putJson("/api/ruang/{$ruangId}", [
            'nama_ruang' => 'Ruang Sidang Utama',
            'gedung' => 'Gedung A',
        ])
            ->assertOk()
            ->assertJsonPath('data.nama_ruang', 'Ruang Sidang Utama')
            ->assertJsonPath('data.gedung', 'Gedung A');

        $this->patchJson("/api/ruang/{$ruangId}", [
            'gedung' => 'Gedung B',
        ])
            ->assertOk()
            ->assertJsonPath('data.nama_ruang', 'Ruang Sidang Utama')
            ->assertJsonPath('data.gedung', 'Gedung B');

        $this->deleteJson("/api/ruang/{$ruangId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson("/api/ruang/{$ruangId}")
            ->assertNotFound();

        $this->assertDatabaseMissing('master_ruang', ['id' => $ruangId]);
    }

    public function test_api_crud_nomor_gedung(): void
    {
        $create = $this->postJson('/api/gedung', [
            'nama_gedung' => 'Gedung TULT',
        ]);

        $create->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_gedung', 'Gedung TULT');

        $gedungId = $create->json('data.id');

        $this->postJson('/api/gedung', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nama_gedung']);

        $this->getJson('/api/gedung?cari=TULT')
            ->assertOk()
            ->assertJsonPath('total', 1);

        $this->getJson("/api/gedung/{$gedungId}")
            ->assertOk()
            ->assertJsonPath('data.nama_gedung', 'Gedung TULT');

        $this->putJson("/api/gedung/{$gedungId}", [
            'nama_gedung' => 'Gedung Cacuk',
        ])
            ->assertOk()
            ->assertJsonPath('data.nama_gedung', 'Gedung Cacuk');

        $this->patchJson("/api/gedung/{$gedungId}", [
            'nama_gedung' => 'Gedung D',
        ])
            ->assertOk()
            ->assertJsonPath('data.nama_gedung', 'Gedung D');

        $this->deleteJson("/api/gedung/{$gedungId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson("/api/gedung/{$gedungId}")
            ->assertNotFound();

        $this->assertDatabaseMissing('nomor_gedung', ['id' => $gedungId]);
    }

    public function test_api_crud_fasilitas_ruang(): void
    {
        $create = $this->postJson('/api/fasilitas', [
            'nama_ruang' => 'Ruang Sidang 2',
            'proyektor' => 'Ada',
            'pc' => 'Tidak Ada',
        ]);

        $create->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.proyektor', 'Ada')
            ->assertJsonPath('data.pc', 'Tidak Ada');

        $fasilitasId = $create->json('data.id');

        $this->postJson('/api/fasilitas', [
            'nama_ruang' => 'Ruang Sidang X',
            'proyektor' => 'Rusak',
            'pc' => 'Ada',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['proyektor']);

        $this->getJson('/api/fasilitas?proyektor=Ada&pc=Tidak Ada')
            ->assertOk()
            ->assertJsonPath('total', 1);

        $this->getJson("/api/fasilitas/{$fasilitasId}")
            ->assertOk()
            ->assertJsonPath('data.nama_ruang', 'Ruang Sidang 2');

        $this->patchJson("/api/fasilitas/{$fasilitasId}", [
            'pc' => 'Ada',
        ])
            ->assertOk()
            ->assertJsonPath('data.proyektor', 'Ada')
            ->assertJsonPath('data.pc', 'Ada');

        $this->putJson("/api/fasilitas/{$fasilitasId}", [
            'nama_ruang' => 'Ruang Sidang 3',
            'proyektor' => 'Tidak Ada',
            'pc' => 'Ada',
        ])
            ->assertOk()
            ->assertJsonPath('data.nama_ruang', 'Ruang Sidang 3')
            ->assertJsonPath('data.proyektor', 'Tidak Ada');

        $this->deleteJson("/api/fasilitas/{$fasilitasId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson("/api/fasilitas/{$fasilitasId}")
            ->assertNotFound();

        $this->assertDatabaseMissing('fasilitas_ruang', ['id' => $fasilitasId]);
    }
}
