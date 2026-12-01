<x-admin-layout title="Penyerahan Unit — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Penyerahan Unit — SRV-2026-0052</h1>
    </x-slot>

    <x-prototype-notice />

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3">
            <h2 class="text-base font-semibold text-on-surface">Rincian Biaya & Pembayaran</h2>
            <dl class="grid grid-cols-2 gap-y-2 text-sm">
                <dt class="text-on-surface-variant">Total Harga Sparepart</dt>
                <dd class="text-right font-semibold tabular-nums">Rp 570.000</dd>

                <dt class="text-on-surface-variant">Biaya Jasa (35%)</dt>
                <dd class="text-right font-semibold tabular-nums">Rp 199.500</dd>

                <dt class="text-on-surface-variant">Total Tagihan</dt>
                <dd class="text-right font-bold tabular-nums">Rp 769.500</dd>

                <dt class="text-on-surface-variant">DP Sudah Dibayar</dt>
                <dd class="text-right text-success tabular-nums">− Rp 200.000</dd>

                <dt class="font-semibold text-on-surface border-t border-outline-variant pt-2">Sisa Bayar</dt>
                <dd class="text-right font-bold text-primary border-t border-outline-variant pt-2 tabular-nums">Rp 569.500</dd>
            </dl>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">Pelunasan Pembayaran</h2>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Nominal Pelunasan (Rp)</label>
                <input type="number" disabled value="569500" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Metode Pembayaran</label>
                <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                    <option>Tunai</option>
                    <option>QRIS</option>
                    <option>Rekening</option>
                </select>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" disabled class="px-4 py-2 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">Catat Pelunasan</button>
                <button type="button" disabled class="px-4 py-2 rounded-lg bg-success/50 text-on-success text-sm font-semibold cursor-not-allowed">Selesaikan Servis</button>
            </div>
        </article>
    </section>
</x-admin-layout>
