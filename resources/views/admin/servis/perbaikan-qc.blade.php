<x-admin-layout title="Perbaikan & QC — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Perbaikan & Quality Control — SRV-2026-0042</h1>
    </x-slot>

    <x-prototype-notice />

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-on-surface">Daftar Part Terpasang & Status Stok</h2>
            <x-status-badge variant="info" icon="build" label="Proses Perbaikan" />
        </div>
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
                        <td class="py-3 pr-3">Baterai Samsung A54</td>
                        <td class="py-3 pr-3 tabular-nums">Rp 280.000</td>
                        <td class="py-3"><x-status-badge variant="success" icon="check_circle" label="Sudah Dikeluarkan" /></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Laporan Kerusakan (Insiden Stok Pengganti)</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div>
                <span class="text-xs text-on-surface-variant">Part yang Rusak</span>
                <p class="font-semibold">Fleksibel Konektor Layar A54</p>
            </div>
            <div>
                <span class="text-xs text-on-surface-variant">Harga Beli (Modal)</span>
                <p class="font-semibold tabular-nums">Rp 120.000</p>
            </div>
            <div>
                <span class="text-xs text-on-surface-variant">Status Penggantian</span>
                <p class="font-semibold text-warning">Belum Dikeluarkan</p>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface">Pilih Label Kerugian (dikunci setelah Selesai)</label>
            <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                <option>KR — Kelalaian Ringan (Teknisi 20% / Layanan 80%)</option>
                <option>KB — Kelalaian Berat (Teknisi 50% / Layanan 50%)</option>
                <option>KK — Kecelakaan Kerja (Teknisi 0% / Layanan 100%)</option>
            </select>
        </div>
        <div class="flex flex-wrap justify-end gap-2">
            <button type="button" disabled class="px-4 py-2 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">Simpan Label & Keluarkan Stok Pengganti</button>
        </div>
    </article>
</x-admin-layout>
