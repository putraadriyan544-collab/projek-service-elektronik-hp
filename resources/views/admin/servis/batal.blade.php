<x-admin-layout title="Perbaikan Batal & Struk Batal — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Perbaikan Batal & Struk Batal</h1>
    </x-slot>

    <x-prototype-notice />

    <article class="max-w-lg mx-auto w-full rounded-xl bg-white border border-outline-variant p-6 shadow-sm flex flex-col gap-4">
        <header class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div>
                <span class="font-mono text-base font-bold">SRV-2026-0058</span>
                <p class="text-xs text-on-surface-variant">Siti Aminah • Samsung Galaxy S24</p>
            </div>
            <x-status-badge variant="error" icon="cancel" label="Perbaikan Batal" />
        </header>

        <dl class="grid grid-cols-2 gap-y-2 text-sm">
            <dt class="text-on-surface-variant">Keputusan</dt>
            <dd class="text-right font-semibold">Ditolak Pelanggan</dd>

            <dt class="text-on-surface-variant">Biaya Diagnosa</dt>
            <dd class="text-right font-semibold tabular-nums">Rp 50.000</dd>

            <dt class="text-on-surface-variant">Status Pembayaran</dt>
            <dd class="text-right">Belum Dibayar</dd>
        </dl>

        <div class="flex justify-end gap-2">
            <button type="button" disabled class="px-4 py-2 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">Catat Lunas Biaya Diagnosa</button>
        </div>
    </article>
</x-admin-layout>
