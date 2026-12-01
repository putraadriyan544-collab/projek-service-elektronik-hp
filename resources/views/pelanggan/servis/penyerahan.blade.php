<x-pelanggan-layout title="Detail Penyerahan Unit — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">Penyerahan Unit — SRV-2026-0052</h1>
        </div>
        <x-status-badge variant="secondary" icon="inventory_2" label="Penyerahan Unit" />
    </x-slot>

    <x-prototype-notice />

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div>
            <h2 class="text-base font-semibold text-on-surface">OPPO Reno 8 (Android)</h2>
            <p class="text-xs text-on-surface-variant">Rincian biaya akhir sebelum pengambilan unit di toko.</p>
        </div>

        <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-outline-variant pt-4">
            <dt class="text-on-surface-variant">Total Part</dt>
            <dd class="text-right font-semibold tabular-nums">Rp 570.000</dd>

            <dt class="text-on-surface-variant">Biaya Jasa</dt>
            <dd class="text-right font-semibold tabular-nums">Rp 199.500</dd>

            <dt class="text-on-surface-variant">Total Tagihan</dt>
            <dd class="text-right font-bold tabular-nums">Rp 769.500</dd>

            <dt class="text-on-surface-variant">DP Sudah Dibayar</dt>
            <dd class="text-right text-success tabular-nums">− Rp 200.000</dd>

            <dt class="font-semibold text-on-surface border-t border-outline-variant pt-2">Sisa Bayar</dt>
            <dd class="text-right font-bold text-primary border-t border-outline-variant pt-2 tabular-nums">Rp 569.500</dd>
        </dl>

        <div class="rounded-lg bg-info-container text-on-info-container p-3 text-xs">
            Unit Anda sudah selesai diperbaiki. Lakukan pelunasan sisa Rp 569.500 di kasir toko saat pengambilan unit (dicatat oleh Admin).
        </div>
    </article>
</x-pelanggan-layout>
