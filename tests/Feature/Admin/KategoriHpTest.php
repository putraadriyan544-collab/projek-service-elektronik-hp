<?php

namespace Tests\Feature\Admin;

use App\Models\Merk;
use App\Models\Platform;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriHpTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_merk_toggle_status_and_create_tipe_hp(): void
    {
        $admin = User::factory()->admin()->create();
        $platform = Platform::create(['nama' => 'Android']);

        $this->actingAs($admin)
            ->post(route('admin.merks.store'), [
                'platform_id' => $platform->id,
                'nama' => 'Samsung',
            ])
            ->assertRedirect();

        $merk = Merk::where('nama', 'Samsung')->firstOrFail();
        $this->assertTrue($merk->is_active);

        $this->actingAs($admin)
            ->patch(route('admin.merks.toggle-status', $merk))
            ->assertRedirect();

        $this->assertFalse($merk->fresh()->is_active);

        $this->actingAs($admin)
            ->post(route('admin.tipe-hps.store'), [
                'merk_id' => $merk->id,
                'nama' => 'Galaxy A54 5G',
            ])
            ->assertRedirect();

        $tipe = TipeHp::where('nama', 'Galaxy A54 5G')->firstOrFail();
        $this->assertSame($merk->id, $tipe->merk_id);
    }

    public function test_duplicate_merk_or_tipe_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $platform = Platform::create(['nama' => 'Android']);
        $merk = Merk::create(['platform_id' => $platform->id, 'nama' => 'Xiaomi']);
        TipeHp::create(['merk_id' => $merk->id, 'nama' => 'Redmi Note 12']);

        $this->actingAs($admin)
            ->post(route('admin.merks.store'), [
                'platform_id' => $platform->id,
                'nama' => 'Xiaomi',
            ])
            ->assertSessionHasErrors('nama');

        $this->actingAs($admin)
            ->post(route('admin.tipe-hps.store'), [
                'merk_id' => $merk->id,
                'nama' => 'Redmi Note 12',
            ])
            ->assertSessionHasErrors('nama');
    }

    public function test_non_admin_cannot_modify_kategori_hp(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();
        $merk = Merk::factory()->create();

        $this->actingAs($pelanggan)
            ->patch(route('admin.merks.toggle-status', $merk))
            ->assertForbidden();
    }
}
