<?php

namespace App\Http\Controllers\Pelanggan;

use App\Enums\TahapServis;
use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ServisController extends Controller
{
    public function index(Request $request): View
    {
        $baseQuery = Servis::query()
            ->with(['tipeHp.merk.platform'])
            ->where('pelanggan_id', $request->user()->id)
            ->latest('id');

        $servisAktif = (clone $baseQuery)
            ->whereNotIn('tahap', [TahapServis::Selesai->value, TahapServis::Batal->value])
            ->get();

        $riwayatServis = (clone $baseQuery)
            ->whereIn('tahap', [TahapServis::Selesai->value, TahapServis::Batal->value])
            ->get();

        return view('pelanggan.dashboard', [
            'servisAktif' => $servisAktif,
            'riwayatServis' => $riwayatServis,
        ]);
    }

    public function showDiagnosa(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load(['tipeHp.merk.platform']);

        return view('pelanggan.servis.diagnosa', [
            'servis' => $servis,
        ]);
    }

    public function showBatal(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load(['pelanggan', 'tipeHp.merk.platform', 'parts', 'pembayarans']);

        return view('pelanggan.servis.batal', [
            'servis' => $servis,
        ]);
    }

    public function showPerbaikanQc(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load(['tipeHp.merk.platform', 'parts.sparepart', 'pembayarans']);

        return view('pelanggan.servis.perbaikan-qc', [
            'servis' => $servis,
        ]);
    }
}
