<x-teknisi-layout title="Riwayat & Laporan Teknisi — HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Riwayat & Laporan Saya</h1>
    </x-slot>

    <x-prototype-notice />

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Total Komisi Diterima (Contoh)</span>
            <p class="mt-1 text-xl font-bold text-success tabular-nums">Rp 1.250.000</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Total Tanggungan Kerusakan</span>
            <p class="mt-1 text-xl font-bold text-error tabular-nums">Rp 147.000</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Sisa Potongan Aktif</span>
            <p class="mt-1 text-xl font-bold text-warning tabular-nums">Rp 0</p>
        </article>
    </section>

    <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Komisi & Kerugian Sendiri</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-outline-variant text-xs text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Kode Servis</th>
                        <th class="py-2 pr-3">Unit HP</th>
                        <th class="py-2 pr-3">Komisi</th>
                        <th class="py-2 pr-3">Potongan</th>
                        <th class="py-2">Diterima</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    <tr>
                        <td class="py-2.5 pr-3 font-mono font-semibold">SRV-2026-0052</td>
                        <td class="py-2.5 pr-3">Xiaomi Redmi Note 12</td>
                        <td class="py-2.5 pr-3 tabular-nums">Rp 149.625</td>
                        <td class="py-2.5 pr-3 text-error tabular-nums">− Rp 147.000</td>
                        <td class="py-2.5 font-semibold text-success tabular-nums">Rp 2.625</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </article>
</x-teknisi-layout>
