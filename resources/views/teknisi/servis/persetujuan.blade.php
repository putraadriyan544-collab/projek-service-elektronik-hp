<x-teknisi-layout title="Persetujuan (Hanya Lihat) — Teknisi HidayahService">
    <x-slot name="header">
        <div>
            <span class="font-mono text-xs font-semibold text-on-surface-variant">SRV-2026-0045</span>
            <h1 class="text-xl font-bold text-on-surface">Persetujuan — Apple iPhone 13 (Hanya Lihat)</h1>
        </div>
        <x-status-badge variant="warning" icon="pending_actions" label="Persetujuan" />
    </x-slot>

    <x-prototype-notice />

    <section class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Keputusan Admin</span>
            <p class="mt-1 font-semibold">Setuju</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Keputusan Pelanggan</span>
            <p class="mt-1 font-semibold text-warning">Menunggu</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">DP Wajib</span>
            <p class="mt-1 font-semibold tabular-nums">Rp 675.000 (Belum Dibayar)</p>
        </article>
    </section>

    <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Part & Status Stok</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-outline-variant text-xs text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Nama Part</th>
                        <th class="py-2 pr-3">Harga Jual</th>
                        <th class="py-2">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    <tr>
                        <td class="py-3 pr-3">LCD iPhone 13 (OEM)</td>
                        <td class="py-3 pr-3 tabular-nums">Rp 1.350.000</td>
                        <td class="py-3"><x-status-badge variant="warning" icon="hourglass_empty" label="Belum Dikeluarkan" /></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </article>
</x-teknisi-layout>
