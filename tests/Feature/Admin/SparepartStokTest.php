<?php

namespace Tests\Feature\Admin;

use App\Enums\JenisMutasiStok;
use App\Models\MutasiStok;
use App\Models\Sparepart;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SparepartStokTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_sparepart_with_tipe_hp_and_initial_stock_mutation(): void
    {
        $admin = User::factory()->admin()->create();
        $tipe = TipeHp::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.store'), [
                'nama' => 'LCD AMOLED A54',
                'harga_beli' => 650000,
                'harga_jual' => 850000,
                'stok' => 5,
                'stok_minimum' => 2,
                'tipe_hp_ids' => [$tipe->id],
            ])
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $sparepart = Sparepart::where('nama', 'LCD AMOLED A54')->firstOrFail();
        $this->assertSame(5, $sparepart->stok);
        $this->assertTrue($sparepart->tipeHps->contains($tipe));

        $mutasi = MutasiStok::where('sparepart_id', $sparepart->id)->firstOrFail();
        $this->assertSame(JenisMutasiStok::Masuk, $mutasi->jenis);
        $this->assertSame(0, $mutasi->stok_sebelum);
        $this->assertSame(5, $mutasi->stok_sesudah);
        $this->assertSame($admin->id, $mutasi->user_id);
    }

    public function test_admin_can_mutate_stock_and_negative_stock_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $sparepart = Sparepart::factory()->create(['stok' => 4]);

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.mutasi.store', $sparepart), [
                'jenis' => JenisMutasiStok::Masuk->value,
                'jumlah' => 3,
                'catatan' => 'Restok supplier',
            ])
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $this->assertSame(7, $sparepart->fresh()->stok);

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.mutasi.store', $sparepart), [
                'jenis' => JenisMutasiStok::Koreksi->value,
                'jumlah' => -10,
                'catatan' => 'Koreksi berlebih',
            ])
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(7, $sparepart->fresh()->stok);
    }

    public function test_admin_can_soft_delete_sparepart(): void
    {
        $admin = User::factory()->admin()->create();
        $sparepart = Sparepart::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.stok-sparepart.destroy', $sparepart))
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $this->assertSoftDeleted('spareparts', ['id' => $sparepart->id]);
    }

    public function test_double_submit_dengan_token_sama_hanya_membuat_satu_sparepart(): void
    {
        $admin = User::factory()->admin()->create();
        $tipeHp = TipeHp::factory()->create();
        $payload = [
            '_submit_token' => 'token-unik-12345',
            'nama' => 'Baterai Samsung Anti Duplikat',
            'harga_beli' => 200000,
            'harga_jual' => 350000,
            'stok' => 20,
            'stok_minimum' => 2,
            'tipe_hp_ids' => [$tipeHp->id],
        ];

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.store'), $payload)
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.store'), $payload)
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $this->assertSame(1, Sparepart::where('nama', 'Baterai Samsung Anti Duplikat')->count());
    }
}
