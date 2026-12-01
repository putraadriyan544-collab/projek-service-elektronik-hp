<x-teknisi-layout title="Proses Perbaikan — Teknisi HidayahService">
    <x-slot name="header">
        <div>
            <span class="font-mono text-xs font-semibold text-on-surface-variant">SRV-2026-0042</span>
            <h1 class="text-xl font-bold text-on-surface">Proses Perbaikan — Samsung Galaxy A54 5G</h1>
        </div>
        <x-status-badge variant="info" icon="build" label="Proses Perbaikan" />
    </x-slot>

    <x-prototype-notice />

    <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-semibold text-on-surface">Part Disetujui</h2>
            <x-status-badge variant="success" icon="check_circle" label="Stok Keluar" />
        </div>
        <p class="text-sm text-on-surface">Baterai Samsung A54 (1 Unit) — Harga Jual: <span class="font-semibold tabular-nums">Rp 280.000</span></p>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Laporan Kerusakan Saya</h2>
        <p class="text-xs text-on-surface-variant">Teknisi hanya melihat harga beli pada laporan kerusakannya sendiri. Setelah diberi label oleh Admin, laporan tidak dapat dicabut.</p>
        <div class="rounded-lg border border-outline-variant bg-surface-low p-4 text-sm flex flex-col gap-1">
            <div class="flex items-center justify-between">
                <span class="font-semibold">Fleksibel Konektor Layar (1x)</span>
                <x-status-badge variant="warning" icon="hourglass_empty" label="Menunggu Label Admin" />
            </div>
            <span class="text-xs text-on-surface-variant">Harga Beli (Modal): Rp 120.000 • Status Part Pengganti: Belum Keluar</span>
        </div>

        <h3 class="text-sm font-semibold text-on-surface pt-2 border-t border-outline-variant">Buat Laporan Kerusakan Baru</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-on-surface">Part Rusak</label>
                <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                    <option>Fleksibel Konektor Layar A54</option>
                    <option>Baterai Samsung A54</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Jumlah</label>
                <input type="number" disabled value="1" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface">Kronologi & Foto</label>
            <textarea rows="2" disabled placeholder="Jelaskan kronologi kerusakan secara singkat..." class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm"></textarea>
        </div>
        <div class="flex justify-end">
            <button type="button" disabled class="px-4 py-2 rounded-lg bg-warning/50 text-on-warning text-sm font-semibold cursor-not-allowed">Kirim Laporan Kerusakan</button>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Ajukan Part Tambahan (Kembali ke Diagnosa → Persetujuan)</h2>
        <p class="text-xs text-on-surface-variant">Jika diperlukan part tambahan di luar kesalahan teknisi, ajukan di sini agar servis kembali ke Diagnosa lalu Persetujuan.</p>
        <div class="flex flex-wrap justify-between items-center gap-3">
            <button type="button" disabled class="px-4 py-2 rounded-lg border border-outline-variant text-sm font-semibold text-on-surface-variant cursor-not-allowed">Ajukan Part Tambahan</button>
            <button type="button" disabled class="px-5 py-2.5 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">Kirim ke QC</button>
        </div>
    </article>
</x-teknisi-layout>
