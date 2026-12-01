<?php

namespace App\Services;

use App\Enums\JenisMutasiStok;
use App\Models\MutasiStok;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SparepartService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $actor): Sparepart
    {
        return DB::transaction(function () use ($data, $actor): Sparepart {
            $stokAwal = (int) $data['stok'];

            $sparepart = Sparepart::create([
                'nama' => $data['nama'],
                'harga_beli' => (int) $data['harga_beli'],
                'harga_jual' => (int) $data['harga_jual'],
                'stok' => $stokAwal,
                'stok_minimum' => (int) $data['stok_minimum'],
            ]);

            $sparepart->tipeHps()->sync($data['tipe_hp_ids']);

            if ($stokAwal > 0) {
                MutasiStok::create([
                    'sparepart_id' => $sparepart->id,
                    'jenis' => JenisMutasiStok::Masuk,
                    'jumlah' => $stokAwal,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $stokAwal,
                    'user_id' => $actor->id,
                    'catatan' => 'Stok awal saat penambahan sparepart',
                    'created_at' => now(),
                ]);
            }

            return $sparepart;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Sparepart $sparepart, array $data): Sparepart
    {
        return DB::transaction(function () use ($sparepart, $data): Sparepart {
            $sparepart->update([
                'nama' => $data['nama'],
                'harga_beli' => (int) $data['harga_beli'],
                'harga_jual' => (int) $data['harga_jual'],
                'stok_minimum' => (int) $data['stok_minimum'],
            ]);

            $sparepart->tipeHps()->sync($data['tipe_hp_ids']);

            return $sparepart->fresh();
        });
    }

    public function mutateStock(
        Sparepart $sparepart,
        JenisMutasiStok $jenis,
        int $jumlah,
        User $actor,
        string $catatan,
    ): MutasiStok {
        return DB::transaction(function () use ($sparepart, $jenis, $jumlah, $actor, $catatan): MutasiStok {
            /** @var Sparepart $locked */
            $locked = Sparepart::query()->whereKey($sparepart->id)->lockForUpdate()->firstOrFail();

            if ($jenis === JenisMutasiStok::Masuk && $jumlah <= 0) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah stok masuk harus lebih dari 0.',
                ]);
            }

            $stokSebelum = $locked->stok;
            $stokSesudah = $stokSebelum + $jumlah;

            if ($stokSesudah < 0) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok akhir tidak boleh kurang dari 0.',
                ]);
            }

            $locked->update(['stok' => $stokSesudah]);

            return MutasiStok::create([
                'sparepart_id' => $locked->id,
                'jenis' => $jenis,
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'user_id' => $actor->id,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });
    }
}
