<x-admin-layout title="Penerimaan Servis — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Penerimaan Servis Baru</h1>
    </x-slot>

    <x-prototype-notice />

    <form class="flex flex-col gap-6">
        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">1. Identitas Perangkat HP</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Platform</label>
                    <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                        <option>Android</option>
                        <option>iOS</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Merk (Hanya Merk Aktif)</label>
                    <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                        <option>Samsung</option>
                        <option>Xiaomi</option>
                        <option>OPPO</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Tipe HP</label>
                    <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                        <option>Galaxy A54 5G</option>
                        <option>Galaxy S24 Ultra (Sparepart Kosong)</option>
                    </select>
                </div>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">2. Data Pelanggan & Keluhan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Pilih Pelanggan Lama atau Buat Baru</label>
                    <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                        <option>Andi Pratama (andi@example.com — 0821-4455-6677)</option>
                        <option>+ Tambah Pelanggan Baru (Email & WhatsApp Wajib)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Email Pelanggan Baru</label>
                    <input type="email" disabled placeholder="pelanggan@contoh.com" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Nama Lengkap Pelanggan Baru</label>
                    <input type="text" disabled placeholder="Contoh: Dewi Lestari" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">No. WhatsApp (Wajib)</label>
                    <input type="tel" disabled placeholder="08xxxxxxxxxx" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Keluhan Pelanggan</label>
                <textarea rows="2" disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm" placeholder="Layar berkedip dan tidak bisa disentuh setelah terjatuh."></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Deskripsi Kondisi Fisik HP Saat Diterima</label>
                <textarea rows="2" disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm" placeholder="Bezel kiri bawah ada goresan, tanpa SIM card."></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Foto Kondisi Awal (Opsional)</label>
                <input type="file" disabled class="mt-1 block w-full text-sm text-on-surface-variant">
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">3. Penugasan Teknisi & Estimasi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Pilih Teknisi (beserta Jabatan)</label>
                    <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                        <option>Hendra Wijaya — Master</option>
                        <option>Fajar Nugroho — Senior</option>
                        <option>Bagas Saputra — Junior</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Kategori Servis</label>
                    <select disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                        <option>Ringan</option>
                        <option>Berat</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Tanggal Estimasi Diagnosa</label>
                    <input type="date" disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Tanggal Estimasi Perbaikan</label>
                    <input type="date" disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Estimasi Nominal (Teks)</label>
                <input type="text" disabled placeholder="Contoh: Rp 500.000 - Rp 900.000" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface">Catatan untuk Teknisi</label>
                <textarea rows="2" disabled class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm" placeholder="Prioritaskan pengecekan konektor fleksibel layar terlebih dahulu."></textarea>
            </div>
        </article>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.servis.struk-awal') }}" class="px-4 py-2.5 rounded-lg border border-outline-variant bg-white text-sm font-semibold text-on-surface hover:bg-surface-low">
                Pratinjau Struk Awal
            </a>
            <button type="button" disabled class="px-5 py-2.5 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">
                Simpan Penerimaan (Aktif Tahap 6)
            </button>
        </div>
    </form>
</x-admin-layout>
