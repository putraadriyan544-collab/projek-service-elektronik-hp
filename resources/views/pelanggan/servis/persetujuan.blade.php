<x-pelanggan-layout title="Detail Persetujuan — Pelanggan HidayahService">
    <x-slot name="header">
        <div>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Servis Saya</a>
            <h1 class="mt-1 text-xl font-bold text-on-surface">Persetujuan — SRV-2026-0045</h1>
        </div>
        <x-status-badge variant="warning" icon="pending_actions" label="Persetujuan" />
    </x-slot>

    <x-prototype-notice />

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-on-surface">Apple iPhone 13 (iOS)</h2>
                <p class="text-xs text-on-surface-variant">Rincian sparepart, DP, biaya diagnosa, dan garansi hasil pengecekan.</p>
            </div>
            <x-status-badge variant="secondary" icon="admin_panel_settings" label="Diwakilkan Admin (Contoh)" />
        </div>

        <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-outline-variant pt-4">
            <dt class="text-on-surface-variant">LCD iPhone 13 (OEM)</dt>
            <dd class="text-right font-semibold tabular-nums">Rp 1.350.000</dd>

            <dt class="text-on-surface-variant">Biaya Diagnosa (jika batal)</dt>
            <dd class="text-right font-semibold tabular-nums">Rp 50.000</dd>

            <dt class="text-on-surface-variant">DP Wajib</dt>
            <dd class="text-right font-bold text-primary tabular-nums">Rp 675.000</dd>

            <dt class="text-on-surface-variant">Estimasi Garansi</dt>
            <dd class="text-right font-semibold">30 Hari (sejak unit diserahkan)</dd>
        </dl>

        <div class="rounded-lg bg-warning-container text-on-warning-container p-3 text-xs">
            <strong>Perhatian:</strong> Setelah Anda membayar DP, servis tidak dapat dibatalkan oleh pelanggan. Pembayaran DP dilakukan di toko dan dicatat oleh Admin.
        </div>

        <div class="flex justify-end gap-3">
            <button type="button" disabled class="px-4 py-2 rounded-lg bg-error/50 text-on-error text-sm font-semibold cursor-not-allowed">Tolak</button>
            <button type="button" disabled class="px-5 py-2 rounded-lg bg-success/50 text-on-success text-sm font-semibold cursor-not-allowed">Setuju</button>
        </div>
    </article>
</x-pelanggan-layout>
