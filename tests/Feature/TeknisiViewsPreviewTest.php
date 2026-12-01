<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeknisiViewsPreviewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, string>
     */
    private function teknisiRoutes(): array
    {
        return [
            '/teknisi/dashboard',
            '/teknisi/servis/diagnosa',
            '/teknisi/servis/persetujuan',
            '/teknisi/servis/perbaikan',
            '/teknisi/servis/qc-penyerahan',
            '/teknisi/laporan',
        ];
    }

    public function test_teknisi_can_view_all_teknisi_pages(): void
    {
        $teknisi = User::factory()->teknisi()->create();

        foreach ($this->teknisiRoutes() as $uri) {
            $this->actingAs($teknisi)->get($uri)->assertOk();
        }
    }

    public function test_non_teknisi_cannot_access_teknisi_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        foreach ($this->teknisiRoutes() as $uri) {
            $this->actingAs($admin)->get($uri)->assertForbidden();
            $this->actingAs($pelanggan)->get($uri)->assertForbidden();
        }
    }
}
