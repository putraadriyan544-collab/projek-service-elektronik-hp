<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSparepartRequest;
use App\Http\Requests\Admin\UpdateSparepartRequest;
use App\Models\MutasiStok;
use App\Models\Sparepart;
use App\Models\TipeHp;
use App\Services\SparepartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SparepartController extends Controller
{
    public function __construct(
        private readonly SparepartService $sparepartService,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        $spareparts = Sparepart::query()
            ->with(['tipeHps.merk.platform'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhereHas('tipeHps', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $tipeHps = TipeHp::query()
            ->with('merk.platform')
            ->orderBy('nama')
            ->get();

        $mutasiTerbaru = MutasiStok::query()
            ->with(['sparepart', 'user'])
            ->latest('created_at')
            ->limit(15)
            ->get();

        return view('admin.stok-sparepart.index', [
            'spareparts' => $spareparts,
            'tipeHps' => $tipeHps,
            'mutasiTerbaru' => $mutasiTerbaru,
            'search' => $search,
        ]);
    }

    public function store(StoreSparepartRequest $request): RedirectResponse
    {
        $this->sparepartService->create($request->validated(), $request->user());

        return redirect()
            ->route('admin.stok-sparepart.index')
            ->with('status', 'Sparepart berhasil ditambahkan.');
    }

    public function update(UpdateSparepartRequest $request, Sparepart $sparepart): RedirectResponse
    {
        $this->sparepartService->update($sparepart, $request->validated());

        return redirect()
            ->route('admin.stok-sparepart.index')
            ->with('status', 'Data sparepart berhasil diperbarui.');
    }

    public function destroy(Sparepart $sparepart): RedirectResponse
    {
        $sparepart->delete();

        return redirect()
            ->route('admin.stok-sparepart.index')
            ->with('status', 'Sparepart berhasil diarsipkan.');
    }
}
