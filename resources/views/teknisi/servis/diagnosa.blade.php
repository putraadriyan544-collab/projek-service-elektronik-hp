<x-teknisi-layout title="Diagnosa Teknisi — HidayahService">
    <x-slot name="header">
        <div>
            <span class="font-mono text-xs font-semibold text-on-surface-variant">SRV-2026-0061</span>
            <h1 class="text-xl font-bold text-on-surface">Diagnosa Unit — Samsung Galaxy A54 5G</h1>
        </div>
        <x-status-badge variant="info" icon="troubleshoot" label="Proses Diagnosa" />
    </x-slot>

    <x-prototype-notice />

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-3 text-sm">
        <h2 class="text-base font-semibold text-on-surface">Informasi Penerimaan Unit</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Keluhan Pelanggan</span>
                <p class="mt-1 text-on-surface">Layar berkedip dan tidak bisa disentuh setelah terjatuh.</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Kondisi Fisik Unit</span>
                <p class="mt-1 text-on-surface">Bezel kiri bawah ada goresan, layar retak di sudut kanan atas.</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Catatan Admin</span>
                <p class="mt-1 text-on-surface">Prioritaskan pengecekan konektor fleksibel layar terlebih dahulu.</p>
            </div>
            <div>
                <span class="text-xs font-semibold text-on-surface-variant">Foto Kondisi Awal</span>
                <p class="mt-1 text-xs font-mono text-on-surface-variant">foto_awal_a54_01.jpg (jika diunggah Admin)</p>
            </div>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Form Hasil Diagnosa</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-on-surface">Pilih Sparepart (Harga Jual)</label>
                <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                    <option>LCD AMOLED Galaxy A54 — Harga Jual Rp 850.000</option>
                    <option>Baterai Samsung A54 — Harga Jual Rp 280.000</option>
                    <option>Tidak Membutuhkan Part</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Jumlah</label>
                <input type="number" disabled value="1" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-on-surface">Deskripsi Jujur & Kebutuhan Penggantian</label>
            <textarea rows="3" disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm" placeholder="Konektor fleksibel aman, namun panel LCD retak di lapisan dalam sehingga harus ganti 1 set LCD AMOLED."></textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-on-surface">Foto Hasil Diagnosa</label>
            <input type="file" disabled class="mt-1 block w-full text-sm text-on-surface-variant">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-on-surface">Nominal DP Wajib (Rp, 0 jika tidak wajib)</label>
                <input type="number" disabled value="400000" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Nominal Biaya Diagnosa (Rp, 0 jika tidak ada)</label>
                <input type="number" disabled value="50000" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-on-surface">Masa Garansi</label>
                <input type="number" disabled value="30" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Satuan Garansi</label>
                <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                    <option>Hari</option>
                    <option>Bulan</option>
                </select>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="button" disabled class="px-5 py-2.5 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">
                Konfirmasi Diagnosa (Aktif Tahap 8)
            </button>
        </div>
    </article>
</x-teknisi-layout>
