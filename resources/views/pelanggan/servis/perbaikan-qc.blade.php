<x-pelanggan-layout title="Detail Perbaikan & QC — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">Detail Perbaikan & QC — SRV-2026-0042</h1>
        </div>
        <x-status-badge variant="info" icon="build" label="Proses Perbaikan" />
    </x-slot>

    <x-prototype-notice />

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div>
            <h2 class="text-base font-semibold text-on-surface">Xiaomi Redmi Note 12 (Android)</h2>
            <p class="text-xs text-on-surface-variant">Rincian sparepart yang disetujui dan status pembayaran DP.</p>
        </div>

        <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-outline-variant pt-4">
            <dt class="text-on-surface-variant">LCD AMOLED Redmi Note 12</dt>
            <dd class="text-right font-semibold tabular-nums">Rp 570.000</dd>

            <dt class="text-on-surface-variant">DP Sudah Dibayar</dt>
            <dd class="text-right font-semibold text-success tabular-nums">Rp 200.000</dd>

            <dt class="text-on-surface-variant">Status Pembayaran</dt>
            <dd class="text-right font-semibold">DP</dd>
        </dl>
    </article>
</x-pelanggan-layout>
