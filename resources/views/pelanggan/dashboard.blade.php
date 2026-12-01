<x-pelanggan-layout title="Servis Saya — Pelanggan HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Servis Saya</h1>
    </x-slot>

    <x-prototype-notice />

    <section class="flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Servis Aktif</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-sm font-bold">SRV-2026-0061</span>
                    <x-status-badge variant="info" icon="troubleshoot" label="Proses Diagnosa" />
                </div>
                <div>
                    <h3 class="text-base font-semibold">Samsung Galaxy A54 5G</h3>
                    <p class="text-xs text-on-surface-variant">Android • Status Bayar: Belum Dibayar</p>
                </div>
                <div class="flex justify-end">
                    <a href="{{ route('pelanggan.servis.diagnosa') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Detail</a>
                </div>
            </article>

            <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-sm font-bold">SRV-2026-0045</span>
                    <x-status-badge variant="warning" icon="pending_actions" label="Persetujuan" />
                </div>
                <div>
                    <h3 class="text-base font-semibold">Apple iPhone 13</h3>
                    <p class="text-xs text-on-surface-variant">iOS • Menunggu Persetujuan Anda</p>
                </div>
                <div class="flex justify-end">
                    <a href="{{ route('pelanggan.servis.persetujuan') }}" class="text-xs font-semibold text-primary hover:underline">Tinjau & Putuskan</a>
                </div>
            </article>

            <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-sm font-bold">SRV-2026-0042</span>
                    <x-status-badge variant="info" icon="build" label="Perbaikan / QC" />
                </div>
                <div>
                    <h3 class="text-base font-semibold">Xiaomi Redmi Note 12</h3>
                    <p class="text-xs text-on-surface-variant">Android • Status Bayar: DP</p>
                </div>
                <div class="flex justify-end">
                    <a href="{{ route('pelanggan.servis.perbaikan-qc') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Detail</a>
                </div>
            </article>

            <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-sm font-bold">SRV-2026-0052</span>
                    <x-status-badge variant="secondary" icon="inventory_2" label="Penyerahan Unit" />
                </div>
                <div>
                    <h3 class="text-base font-semibold">OPPO Reno 8</h3>
                    <p class="text-xs text-on-surface-variant">Android • Siap Diambil</p>
                </div>
                <div class="flex justify-end">
                    <a href="{{ route('pelanggan.servis.penyerahan') }}" class="text-xs font-semibold text-primary hover:underline">Rincian Biaya Akhir</a>
                </div>
            </article>
        </div>
    </section>

    <section class="flex flex-col gap-3">
        <h2 class="text-base font-semibold text-on-surface">Riwayat Servis</h2>
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-mono text-sm font-bold">SRV-2026-0058</span>
                    <x-status-badge variant="error" icon="cancel" label="Perbaikan Batal" />
                </div>
                <p class="mt-1 text-sm font-semibold">Samsung Galaxy S24</p>
            </div>
            <a href="{{ route('pelanggan.servis.batal') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Detail Batal</a>
        </article>
    </section>
</x-pelanggan-layout>
