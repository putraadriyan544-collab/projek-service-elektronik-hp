<x-teknisi-layout title="Daftar Tugas — Teknisi HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Daftar Tugas Saya</h1>
    </x-slot>

    <x-prototype-notice />

    <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-sm font-bold text-on-surface">SRV-2026-0061</span>
                <x-status-badge variant="info" icon="troubleshoot" label="Proses Diagnosa" />
            </div>
            <div>
                <h2 class="text-base font-semibold text-on-surface">Samsung Galaxy A54 5G</h2>
                <p class="text-xs text-on-surface-variant">Keluhan: Layar berkedip dan tidak bisa disentuh setelah terjatuh.</p>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('teknisi.servis.diagnosa') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                    <span>Kerjakan Diagnosa</span>
                </a>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-sm font-bold text-on-surface">SRV-2026-0045</span>
                <x-status-badge variant="warning" icon="pending_actions" label="Persetujuan" />
            </div>
            <div>
                <h2 class="text-base font-semibold text-on-surface">Apple iPhone 13</h2>
                <p class="text-xs text-on-surface-variant">Menunggu persetujuan Admin & Pelanggan serta pengeluaran stok.</p>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('teknisi.servis.persetujuan') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-outline-variant text-xs font-semibold text-on-surface hover:bg-surface-low">
                    <span>Lihat Status</span>
                </a>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-sm font-bold text-on-surface">SRV-2026-0042</span>
                <x-status-badge variant="info" icon="build" label="Proses Perbaikan" />
            </div>
            <div>
                <h2 class="text-base font-semibold text-on-surface">Samsung Galaxy A54 5G</h2>
                <p class="text-xs text-on-surface-variant">Part: Baterai Samsung A54 (Sudah Dikeluarkan).</p>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('teknisi.servis.perbaikan') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                    <span>Buka Perbaikan</span>
                </a>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-sm font-bold text-on-surface">SRV-2026-0050</span>
                <x-status-badge variant="secondary" icon="verified" label="Quality Control" />
            </div>
            <div>
                <h2 class="text-base font-semibold text-on-surface">Xiaomi Redmi Note 12</h2>
                <p class="text-xs text-on-surface-variant">Uji fungsi unit sebelum diserahkan ke Admin.</p>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('teknisi.servis.qc-penyerahan') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs font-semibold hover:bg-primary-container">
                    <span>Uji QC</span>
                </a>
            </div>
        </article>
    </section>
</x-teknisi-layout>
