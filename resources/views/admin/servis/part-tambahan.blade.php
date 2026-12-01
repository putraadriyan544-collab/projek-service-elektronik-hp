<x-admin-layout title="Part Tambahan — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Part Tambahan — SRV-2026-0042</h1>
    </x-slot>

    <x-prototype-notice message="Data Contoh (Sementara) — Part tambahan diajukan oleh Teknisi, lalu kembali ke Proses Diagnosa dan Persetujuan (hanya tambahannya)." />

    <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Pengajuan Part Tambahan dari Teknisi</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            <div>
                <dt class="text-xs text-on-surface-variant">Nama Part Tambahan</dt>
                <dd class="font-semibold">IC Charging Samsung A54</dd>
            </div>
            <div>
                <dt class="text-xs text-on-surface-variant">Tambahan Biaya</dt>
                <dd class="font-semibold tabular-nums">Rp 250.000</dd>
            </div>
            <div>
                <dt class="text-xs text-on-surface-variant">Status Persetujuan</dt>
                <dd><x-status-badge variant="warning" icon="schedule" label="Menunggu Admin & Pelanggan" /></dd>
            </div>
        </dl>
        <div class="flex flex-wrap gap-2">
            <button type="button" disabled class="px-4 py-2 rounded-lg bg-success/50 text-on-success text-sm font-semibold cursor-not-allowed">Setujui Part Tambahan</button>
            <button type="button" disabled class="px-4 py-2 rounded-lg border border-outline-variant text-sm font-semibold text-on-surface-variant cursor-not-allowed">Tolak & Lanjut Perbaikan</button>
        </div>
    </article>

    <article class="rounded-xl bg-white border border-error/30 p-6 flex flex-col gap-3">
        <h2 class="text-base font-semibold text-error">Pengecualian: Batalkan Servis</h2>
        <p class="text-xs text-on-surface-variant">
            Hanya dilakukan Admin jika HP tidak bisa diperbaiki tanpa part tambahan yang ditolak. DP dikembalikan penuh dan part layak kembali ke stok.
        </p>
        <div>
            <label class="block text-xs font-semibold text-on-surface">Alasan Pembatalan (Wajib)</label>
            <textarea rows="2" disabled placeholder="Contoh: HP tidak dapat diperbaiki tanpa IC Charging dan pelanggan menolak biaya tambahan." class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm"></textarea>
        </div>
        <div class="flex justify-end">
            <button type="button" disabled class="px-4 py-2 rounded-lg bg-error/50 text-on-error text-sm font-semibold cursor-not-allowed">Batalkan Servis (Aktif Tahap 10)</button>
        </div>
    </article>
</x-admin-layout>
