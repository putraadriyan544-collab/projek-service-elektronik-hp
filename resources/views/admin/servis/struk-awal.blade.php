<x-admin-layout title="Struk Awal — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Struk Awal Penerimaan Servis</h1>
    </x-slot>

    <x-slot name="headerActions">
        <button type="button" disabled class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">
            <span class="material-symbols-outlined text-base" aria-hidden="true">print</span>
            <span>Cetak Struk (Aktif Tahap 6)</span>
        </button>
    </x-slot>

    <x-prototype-notice message="Data Contoh (Sementara) — Sesuai aturan terbaru, login memakai Email & Password sementara (tanpa username)." />

    <article class="max-w-lg mx-auto w-full rounded-xl bg-white border border-outline-variant p-6 shadow-sm flex flex-col gap-4">
        <header class="border-b border-dashed border-outline-variant pb-4 text-center">
            <h2 class="text-lg font-bold text-on-surface">HidayahService</h2>
            <p class="text-xs text-on-surface-variant">Struk Penerimaan Unit (Hanya Admin)</p>
        </header>

        <dl class="grid grid-cols-2 gap-y-2.5 text-sm">
            <dt class="text-on-surface-variant">Kode Service</dt>
            <dd class="font-mono font-semibold text-right">SRV-2026-0061</dd>

            <dt class="text-on-surface-variant">Kategori</dt>
            <dd class="font-semibold text-right">Berat</dd>

            <dt class="text-on-surface-variant">Email Akun</dt>
            <dd class="font-mono text-right">dewi@contoh.com</dd>

            <dt class="text-on-surface-variant">Password Sementara</dt>
            <dd class="font-mono font-semibold text-right">Hidayah#8421</dd>

            <dt class="text-on-surface-variant">Est. Diagnosa</dt>
            <dd class="text-right">1 Des 2026</dd>

            <dt class="text-on-surface-variant">Est. Perbaikan</dt>
            <dd class="text-right">3 Des 2026</dd>

            <dt class="text-on-surface-variant">Estimasi Nominal</dt>
            <dd class="font-semibold text-right">Rp 500.000 - Rp 900.000</dd>
        </dl>

        <p class="text-xs text-warning bg-warning-container rounded-lg p-3">
            Password bersifat sementara dan wajib diganti saat pelanggan login pertama kali.
        </p>
    </article>
</x-admin-layout>
