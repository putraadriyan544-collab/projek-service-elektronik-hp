<x-admin-layout title="Laporan — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Laporan Keuangan, Kerusakan & Servis Batal</h1>
    </x-slot>

    <x-prototype-notice />

    <section class="rounded-xl bg-white border border-outline-variant p-4 flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-xs font-semibold text-on-surface">Dari Tanggal</label>
            <input type="date" disabled class="mt-1 rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface">Sampai Tanggal</label>
            <input type="date" disabled class="mt-1 rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
        </div>
        <button type="button" disabled class="px-4 py-2 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">Terapkan Filter</button>
    </section>

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Rincian Keuntungan Servis Selesai</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-outline-variant text-xs text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Tanggal</th>
                        <th class="py-2 pr-3">Kode Servis</th>
                        <th class="py-2 pr-3">Total Biaya</th>
                        <th class="py-2 pr-3">Komisi Teknisi</th>
                        <th class="py-2">Laba Layanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    <tr>
                        <td class="py-2.5 pr-3">1 Des 2026</td>
                        <td class="py-2.5 pr-3 font-mono font-semibold">SRV-2026-0052</td>
                        <td class="py-2.5 pr-3 tabular-nums">Rp 769.500</td>
                        <td class="py-2.5 pr-3 tabular-nums">Rp 149.625</td>
                        <td class="py-2.5 font-semibold text-success tabular-nums">Rp 119.875</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Rincian Kerugian (KR / KB / KK)</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-outline-variant text-xs text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Tanggal</th>
                        <th class="py-2 pr-3">Kode Servis</th>
                        <th class="py-2 pr-3">Label</th>
                        <th class="py-2 pr-3">Porsi Teknisi</th>
                        <th class="py-2">Porsi Layanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    <tr>
                        <td class="py-2.5 pr-3">1 Des 2026</td>
                        <td class="py-2.5 pr-3 font-mono font-semibold">SRV-2026-0042</td>
                        <td class="py-2.5 pr-3">KB (50/50)</td>
                        <td class="py-2.5 pr-3 tabular-nums">Rp 120.000</td>
                        <td class="py-2.5 tabular-nums">Rp 120.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>
