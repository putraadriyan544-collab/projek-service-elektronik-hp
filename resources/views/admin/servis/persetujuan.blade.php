<x-admin-layout title="Persetujuan Servis — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Persetujuan Servis — SRV-2026-0045</h1>
    </x-slot>

    <x-prototype-notice />

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Total Harga Part</span>
            <p class="mt-1 text-lg font-bold tabular-nums">Rp 1.350.000</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">DP Wajib</span>
            <p class="mt-1 text-lg font-bold tabular-nums">Rp 675.000</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Biaya Diagnosa</span>
            <p class="mt-1 text-lg font-bold tabular-nums">Rp 50.000</p>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-4">
            <span class="text-xs text-on-surface-variant">Garansi Perbaikan</span>
            <p class="mt-1 text-lg font-bold">30 Hari</p>
        </article>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <h2 class="text-base font-semibold text-on-surface">Keputusan Admin</h2>
            <x-status-badge variant="warning" icon="schedule" label="Menunggu Keputusan Admin" />
            <p class="text-xs text-on-surface-variant">Selama Admin belum menyetujui, perintah pembayaran DP belum tersedia.</p>
            <div class="flex gap-2">
                <button type="button" disabled class="px-4 py-2 rounded-lg bg-success/50 text-on-success text-sm font-semibold cursor-not-allowed">Setuju</button>
                <button type="button" disabled class="px-4 py-2 rounded-lg bg-error/50 text-on-error text-sm font-semibold cursor-not-allowed">Tidak Setuju</button>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <h2 class="text-base font-semibold text-on-surface">Keputusan Pelanggan</h2>
            <x-status-badge variant="warning" icon="schedule" label="Menunggu" />
            <p class="text-xs text-on-surface-variant">Gunakan tombol Wakili Pelanggan hanya jika pelanggan tidak bisa menyetujui di website.</p>
            <div class="flex flex-wrap gap-2">
                <button type="button" disabled class="px-4 py-2 rounded-lg border border-outline-variant text-sm font-semibold text-on-surface-variant cursor-not-allowed">Wakili Pelanggan (Setuju)</button>
            </div>
        </article>
    </section>

    <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-on-surface">Sparepart Dibutuhkan</h2>
            <x-status-badge variant="warning" icon="hourglass_empty" label="Menunggu Sparepart" />
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-outline-variant text-xs text-on-surface-variant">
                    <tr>
                        <th class="py-2 pr-3">Nama Part</th>
                        <th class="py-2 pr-3">Harga Jual</th>
                        <th class="py-2 pr-3">Status Stok</th>
                        <th class="py-2">Aksi Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    <tr>
                        <td class="py-3 pr-3">LCD iPhone 13 (OEM)</td>
                        <td class="py-3 pr-3 tabular-nums">Rp 1.350.000</td>
                        <td class="py-3 pr-3">Belum Dikeluarkan</td>
                        <td class="py-3">
                            <button type="button" disabled class="px-3 py-1.5 rounded-lg bg-primary/50 text-on-primary text-xs font-semibold cursor-not-allowed">Keluarkan Stok</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Pembayaran DP & Mulai Perbaikan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-on-surface">Nominal DP (Rp)</label>
                <input type="number" disabled value="675000" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Metode Pembayaran</label>
                <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                    <option>Tunai</option>
                    <option>QRIS</option>
                    <option>Rekening</option>
                </select>
            </div>
        </div>
        <div class="flex flex-wrap justify-between gap-3">
            <button type="button" disabled class="px-4 py-2 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">Catat Pembayaran DP</button>
            <button type="button" disabled class="px-4 py-2 rounded-lg bg-success/50 text-on-success text-sm font-semibold cursor-not-allowed">Pindah ke Proses Perbaikan</button>
        </div>
    </article>
</x-admin-layout>
