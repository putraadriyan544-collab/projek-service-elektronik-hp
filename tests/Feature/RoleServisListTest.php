<?php

namespace Tests\Feature;

use App\Models\Servis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleServisListTest extends TestCase
{
    use RefreshDatabase;

    public function test_teknisi_sees_only_own_assigned_servis(): void
    {
        $teknisiA = User::factory()->teknisi()->create();
        $teknisiB = User::factory()->teknisi()->create();

        Servis::factory()->create(['kode_service' => 'SRV-TEKAAAAA', 'teknisi_id' => $teknisiA->id]);
        Servis::factory()->create(['kode_service' => 'SRV-TEKBBBBB', 'teknisi_id' => $teknisiB->id]);

        $this->actingAs($teknisiA)
            ->get(route('teknisi.dashboard'))
            ->assertOk()
            ->assertSee('SRV-TEKAAAAA')
            ->assertDontSee('SRV-TEKBBBBB');
    }

    public function test_pelanggan_sees_only_own_servis(): void
    {
        $pelangganA = User::factory()->pelanggan()->create();
        $pelangganB = User::factory()->pelanggan()->create();

        Servis::factory()->diagnosa()->create(['kode_service' => 'SRV-PELAAAAA', 'pelanggan_id' => $pelangganA->id]);
        Servis::factory()->selesai()->create(['kode_service' => 'SRV-PELBBBBB', 'pelanggan_id' => $pelangganB->id]);

        $this->actingAs($pelangganA)
            ->get(route('pelanggan.dashboard'))
            ->assertOk()
            ->assertSee('SRV-PELAAAAA')
            ->assertDontSee('SRV-PELBBBBB');
    }
}
