<x-teknisi-layout title="Daftar Tugas — Teknisi HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Daftar Tugas Saya</h1>
    </x-slot>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($tugas as $item)
            <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-sm font-bold text-on-surface">{{ $item->kode_service }}</span>
                    <x-status-badge variant="info" icon="info" :label="$item->tahap->label()" />
                </div>
                <div>
                    <h2 class="text-base font-semibold text-on-surface">
                        {{ $item->tipeHp?->merk?->nama }} {{ $item->tipeHp?->nama }}
                    </h2>
                    <p class="text-xs text-on-surface-variant">Keluhan: {{ $item->keluhan }}</p>
                </div>
                @if ($item->tahap === \App\Enums\TahapServis::Diagnosa)
                    <div class="flex justify-end">
                        <a href="{{ route('teknisi.servis.diagnosa', $item) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                            Kerjakan Diagnosa
                        </a>
                    </div>
                @elseif ($item->tahap === \App\Enums\TahapServis::Persetujuan)
                    <div class="flex justify-end">
                        <a href="{{ route('teknisi.servis.persetujuan', $item) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-low">
                            Lihat Persetujuan
                        </a>
                    </div>
                @elseif ($item->tahap === \App\Enums\TahapServis::Perbaikan)
                    <div class="flex justify-end">
                        <a href="{{ route('teknisi.servis.perbaikan', $item) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                            Perbaikan & Kerusakan
                        </a>
                    </div>
                @elseif (in_array($item->tahap, [\App\Enums\TahapServis::Qc, \App\Enums\TahapServis::Penyerahan, \App\Enums\TahapServis::Selesai], true))
                    <div class="flex justify-end">
                        <a href="{{ route('teknisi.servis.qc-penyerahan', $item) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-low">
                            QC &amp; Penyerahan
                        </a>
                    </div>
                @endif
            </article>
        @empty
            <div class="md:col-span-2 rounded-xl bg-white border border-outline-variant p-6 text-center text-sm text-on-surface-variant">
                Belum ada tugas servis yang ditugaskan kepada Anda.
            </div>
        @endforelse
    </section>

    @if ($tugas->hasPages())
        <div>{{ $tugas->links() }}</div>
    @endif
</x-teknisi-layout>
