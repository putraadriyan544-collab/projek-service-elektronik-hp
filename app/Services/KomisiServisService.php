<?php

namespace App\Services;

use App\Models\Servis;

class KomisiServisService
{
    /**
     * Titik integrasi perhitungan komisi dan pembekuan keuangan servis selesai.
     * Perhitungan detail komisi, potongan sisa_potongan, dan hasil layanan
     * akan dilengkapi pada Tahap 12.
     */
    public function hitungDanBekukan(Servis $servis): void
    {
        if ($servis->keuangan_dibekukan_at === null) {
            $servis->keuangan_dibekukan_at = now();
        }
    }
}
