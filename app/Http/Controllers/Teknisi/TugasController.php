<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TugasController extends Controller
{
    public function index(Request $request): View
    {
        $tugas = Servis::query()
            ->with(['tipeHp.merk.platform'])
            ->where('teknisi_id', $request->user()->id)
            ->latest('id')
            ->paginate(15);

        return view('teknisi.dashboard', [
            'tugas' => $tugas,
        ]);
    }
}
