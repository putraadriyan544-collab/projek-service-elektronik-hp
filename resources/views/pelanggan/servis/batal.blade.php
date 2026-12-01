<x-pelanggan-layout title="Detail Servis Batal — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">Detail Servis Batal — SRV-2026-0058</h1>
        </div>
        <x-status-badge variant="error" icon="cancel" label="Perbaikan Batal" />
    </x-slot>

    <x-prototype-notice />

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Samsung Galaxy S24 (Android)</h2>

        <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-outline-variant pt-4">
            <dt class="text-on-surface-variant">Keputusan</dt>
            <dd class="text-right font-semibold">Ditolak Pelanggan</dd>

            <dt class="text-on-surface-variant">Biaya Diagnosa</dt>
            <dd class="text-right font-semibold tabular-nums">Rp 50.000</dd>

            <dt class="text-on-surface-variant">Status Pembayaran</dt>
            <dd class="text-right">Belum Dibayar</dd>
        </dl>

        <div class="flex justify-end">
            <button type="button" disabled class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">
                <span class="material-symbols-outlined text-base" aria-hidden="true">receipt_long</span>
                <span>Cetak Struk Batal (Aktif Tahap 9)</span>
            </button>
        </div>
    </article>
</x-pelanggan-layout>
