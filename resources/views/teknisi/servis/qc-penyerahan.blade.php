<x-teknisi-layout title="QC & Penyerahan Unit — Teknisi HidayahService">
    <x-slot name="header">
        <div>
            <span class="font-mono text-xs font-semibold text-on-surface-variant">SRV-2026-0050</span>
            <h1 class="text-xl font-bold text-on-surface">Quality Control — Xiaomi Redmi Note 12</h1>
        </div>
        <x-status-badge variant="secondary" icon="verified" label="Quality Control" />
    </x-slot>

    <x-prototype-notice />

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Checklist Uji Fungsi Unit</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            @foreach ([
                'Layar & Respons Sentuh',
                'Pengisian Daya & Baterai',
                'Speaker, Mic & Earphone',
                'Kamera Depan & Belakang',
                'Sinyal Seluler & Wi-Fi',
                'Tombol Fisik & Sensor Sidik Jari',
            ] as $item)
                <label class="flex items-center gap-2.5 p-3 rounded-lg border border-outline-variant bg-surface-low">
                    <input type="checkbox" disabled class="h-4 w-4 rounded border-outline-variant">
                    <span>{{ $item }}</span>
                </label>
            @endforeach
        </div>
        <div class="flex flex-wrap justify-end gap-2 pt-2">
            <button type="button" disabled class="px-4 py-2 rounded-lg bg-error/50 text-on-error text-sm font-semibold cursor-not-allowed">Gagal, Kembali ke Perbaikan</button>
            <button type="button" disabled class="px-5 py-2 rounded-lg bg-success/50 text-on-success text-sm font-semibold cursor-not-allowed">Lolos QC</button>
        </div>
    </article>

    <article class="rounded-xl bg-surface-low border border-outline-variant p-5 flex flex-col gap-2">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-on-surface">Penyerahan Unit (Hanya Lihat)</h2>
            <span class="text-xs font-semibold text-on-surface-variant">Teknisi tidak dapat mengganti tahap</span>
        </div>
        <p class="text-xs text-on-surface-variant">Setelah lolos QC, Admin mencatat pelunasan pembayaran dan memindahkan tahap ke Selesai.</p>
    </article>
</x-teknisi-layout>
