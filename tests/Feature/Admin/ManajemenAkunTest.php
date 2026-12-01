<?php

namespace Tests\Feature\Admin;

use App\Enums\JabatanTeknisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ManajemenAkunTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_teknisi_with_jabatan_and_temporary_password(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.akun.store'), [
            'role' => 'teknisi',
            'name' => 'Fajar Nugroho',
            'email' => 'fajar@hidayah.test',
            'jabatan' => JabatanTeknisi::Senior->value,
            'password' => 'TempTeknisi123',
        ]);

        $response->assertRedirect(route('admin.akun.index'));

        $teknisi = User::where('email', 'fajar@hidayah.test')->firstOrFail();
        $this->assertTrue($teknisi->hasRole('teknisi'));
        $this->assertSame(JabatanTeknisi::Senior, $teknisi->jabatan);
        $this->assertTrue($teknisi->must_change_password);
        $this->assertTrue(Hash::check('TempTeknisi123', $teknisi->password));
    }

    public function test_admin_can_create_pelanggan_with_required_whatsapp(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.akun.index'))
            ->post(route('admin.akun.store'), [
                'role' => 'pelanggan',
                'name' => 'Tanpa WA',
                'email' => 'tanpawa@example.com',
                'password' => 'TempPass123',
            ])
            ->assertSessionHasErrors('whatsapp');

        $this->actingAs($admin)->post(route('admin.akun.store'), [
            'role' => 'pelanggan',
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'whatsapp' => '081234567890',
            'password' => 'TempPass123',
        ])->assertRedirect(route('admin.akun.index'));

        $pelanggan = User::where('email', 'dewi@example.com')->firstOrFail();
        $this->assertTrue($pelanggan->hasRole('pelanggan'));
        $this->assertSame('081234567890', $pelanggan->whatsapp);
        $this->assertTrue($pelanggan->must_change_password);
    }

    public function test_admin_can_update_account_and_filter_by_role(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi(JabatanTeknisi::Junior)->create(['name' => 'Teknisi Lama']);
        User::factory()->pelanggan()->create(['name' => 'Pelanggan Satu']);

        $this->actingAs($admin)
            ->get(route('admin.akun.index', ['role' => 'teknisi']))
            ->assertOk()
            ->assertSee('Teknisi Lama')
            ->assertDontSee('Pelanggan Satu');

        $this->actingAs($admin)
            ->put(route('admin.akun.update', $teknisi), [
                'name' => 'Teknisi Master Baru',
                'email' => $teknisi->email,
                'jabatan' => JabatanTeknisi::Master->value,
            ])
            ->assertRedirect(route('admin.akun.index'));

        $this->assertSame(JabatanTeknisi::Master, $teknisi->fresh()->jabatan);
    }

    public function test_non_admin_cannot_manage_accounts(): void
    {
        $teknisi = User::factory()->teknisi()->create();

        $this->actingAs($teknisi)->post(route('admin.akun.store'), [])->assertForbidden();
    }
}
