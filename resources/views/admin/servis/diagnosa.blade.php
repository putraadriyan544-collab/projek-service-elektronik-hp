<x-admin-layout title="Detail Proses Diagnosa — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Detail Servis — Proses Diagnosa</h1>
    </x-slot>

    <x-prototype-notice />

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant pb-4">
            <div>
                <span class="font-mono text-lg font-bold text-on-surface">SRV-2026-0061</span>
                <p class="text-sm text-on-surface-variant">Samsung Galaxy A54 5G • Andi Pratama • Teknisi: Fajar Nugroho (Senior)</p>
            </div>
            <x-status-badge variant="info" icon="troubleshoot" label="Proses Diagnosa" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <h2 class="font-semibold text-on-surface">Status Pembayaran</h2>
                <p class="mt-1 text-on-surface-variant">Belum Dibayar</p>
            </div>
            <div>
                <h2 class="font-semibold text-on-surface">Keluhan & Kondisi Awal</h2>
                <p class="mt-1 text-on-surface-variant">Layar berkedip setelah terjatuh; bezel kiri bawah ada goresan.</p>
            </div>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-error/30 p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-error">Hapus Struk Servis (Soft Delete)</h2>
        <p class="text-xs text-on-surface-variant">
            Hanya dapat dilakukan Admin selama tahap Proses Diagnosa. Tidak masuk laporan keuangan atau servis batal, akun pelanggan tidak dihapus, dan kode service tidak dipakai ulang.
        </p>
        <div>
            <label class="block text-xs font-semibold text-on-surface">Alasan Penghapusan (Wajib)</label>
            <textarea rows="2" disabled placeholder="Contoh: Salah input data unit pelanggan / pelanggan langsung membatalkan sebelum dicek" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm"></textarea>
        </div>
        <div class="flex justify-end">
            <button type="button" disabled class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-error/50 text-on-error text-sm font-semibold cursor-not-allowed">
                <span class="material-symbols-outlined text-base" aria-hidden="true">delete</span>
                <span>Hapus Struk (Aktif Tahap 8)</span>
            </button>
        </div>
    </article>
</x-admin-layout>
