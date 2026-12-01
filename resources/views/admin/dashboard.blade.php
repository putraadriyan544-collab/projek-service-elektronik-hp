<x-admin-layout title="Dashboard Admin — HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Dashboard</h1>
    </x-slot>

    <x-slot name="headerActions">
        <a href="{{ route('admin.servis.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors duration-120">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
            <span>Penerimaan Servis</span>
        </a>
    </x-slot>

    <x-prototype-notice />

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold text-on-surface-variant">Keuntungan Layanan (Contoh)</span>
            <span class="text-2xl font-bold text-success tabular-nums">Rp 4.850.000</span>
            <span class="text-xs text-on-surface-variant">Dari servis berstatus Selesai</span>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold text-on-surface-variant">Kerugian Kerusakan (Contoh)</span>
            <span class="text-2xl font-bold text-error tabular-nums">Rp 353.000</span>
            <span class="text-xs text-on-surface-variant">Porsi layanan KR / KB / KK</span>
        </article>
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-1">
            <span class="text-xs font-semibold text-on-surface-variant">Total Servis Aktif</span>
            <span class="text-2xl font-bold text-primary tabular-nums">12 Unit</span>
            <span class="text-xs text-on-surface-variant">Diagnosa s.d. Penyerahan</span>
        </article>
    </section>

    <section class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
        <h2 class="text-base font-semibold text-on-surface">Jumlah Servis per Tahap</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Diagnosa</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">3</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Persetujuan</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">4</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Perbaikan</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">3</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Quality Control</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">1</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Penyerahan</span>
                <p class="mt-1 text-lg font-bold text-on-surface tabular-nums">1</p>
            </div>
            <div class="rounded-lg bg-surface-low p-3 border border-outline-variant">
                <span class="text-xs text-on-surface-variant">Selesai</span>
                <p class="mt-1 text-lg font-bold text-success tabular-nums">28</p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <article class="lg:col-span-2 rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-on-surface">Servis yang Perlu Tindakan</h2>
                <a href="{{ route('admin.servis.index') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-outline-variant text-xs text-on-surface-variant">
                        <tr>
                            <th class="py-2 pr-3">Kode</th>
                            <th class="py-2 pr-3">Unit & Pelanggan</th>
                            <th class="py-2 pr-3">Tahap</th>
                            <th class="py-2">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        <tr>
                            <td class="py-3 pr-3 font-mono font-semibold">SRV-2026-0045</td>
                            <td class="py-3 pr-3">Apple iPhone 13 • Rina Wijaya</td>
                            <td class="py-3 pr-3"><x-status-badge variant="warning" icon="pending_actions" label="Persetujuan" /></td>
                            <td class="py-3"><a href="{{ route('admin.servis.index', ['tahap' => 'persetujuan']) }}" class="text-xs font-semibold text-primary hover:underline">Tinjau</a></td>
                        </tr>
                        <tr>
                            <td class="py-3 pr-3 font-mono font-semibold">SRV-2026-0042</td>
                            <td class="py-3 pr-3">Samsung Galaxy A54 5G • Andi Pratama</td>
                            <td class="py-3 pr-3"><x-status-badge variant="info" icon="build" label="Perbaikan" /></td>
                            <td class="py-3"><a href="{{ route('admin.servis.index', ['tahap' => 'perbaikan']) }}" class="text-xs font-semibold text-primary hover:underline">Cek Stok/Label</a></td>
                        </tr>
                        <tr>
                            <td class="py-3 pr-3 font-mono font-semibold">SRV-2026-0052</td>
                            <td class="py-3 pr-3">Xiaomi Redmi Note 12 • Dedi Kurniawan</td>
                            <td class="py-3 pr-3"><x-status-badge variant="secondary" icon="inventory_2" label="Penyerahan" /></td>
                            <td class="py-3"><a href="{{ route('admin.servis.index', ['tahap' => 'penyerahan']) }}" class="text-xs font-semibold text-primary hover:underline">Pelunasan</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-on-surface">Stok Menipis</h2>
                <a href="{{ route('admin.stok-sparepart.index') }}" class="text-xs font-semibold text-primary hover:underline">Kelola Stok</a>
            </div>
            <ul class="divide-y divide-outline-variant text-sm">
                <li class="py-2.5 flex items-center justify-between">
                    <span>LCD AMOLED Galaxy A54</span>
                    <span class="font-semibold text-warning tabular-nums">Sisa 2</span>
                </li>
                <li class="py-2.5 flex items-center justify-between">
                    <span>IC Charging Galaxy A54</span>
                    <span class="font-semibold text-error tabular-nums">Habis (0)</span>
                </li>
                <li class="py-2.5 flex items-center justify-between">
                    <span>Baterai iPhone 13</span>
                    <span class="font-semibold text-warning tabular-nums">Sisa 1</span>
                </li>
            </ul>
        </article>
    </section>
</x-admin-layout>
