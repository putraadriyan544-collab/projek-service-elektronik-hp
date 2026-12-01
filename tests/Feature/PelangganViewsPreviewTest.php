<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelangganViewsPreviewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, string>
     */
    private function pelangganRoutes(): array
    {
        return [
            '/pelanggan/dashboard',
            '/pelanggan/servis/diagnosa',
            '/pelanggan/servis/persetujuan',
            '/pelanggan/servis/perbaikan-qc',
            '/pelanggan/servis/penyerahan',
            '/pelanggan/servis/batal',
        ];
    }

    public function test_pelanggan_can_view_all_pelanggan_pages(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();

        foreach ($this->pelangganRoutes() as $uri) {
            $this->actingAs($pelanggan)->get($uri)->assertOk();
        }
    }

    public function test_non_pelanggan_cannot_access_pelanggan_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create();

        foreach ($this->pelangganRoutes() as $uri) {
            $this->actingAs($admin)->get($uri)->assertForbidden();
            $this->actingAs($teknisi)->get($uri)->assertForbidden();
        }
    }
}
