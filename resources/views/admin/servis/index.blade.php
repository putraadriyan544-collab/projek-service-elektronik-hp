<x-admin-layout title="Daftar Servis — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Daftar Servis</h1>
    </x-slot>

    <x-slot name="headerActions">
        <a href="{{ route('admin.servis.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
            <span>Penerimaan Baru</span>
        </a>
    </x-slot>

    <x-prototype-notice />

    <section class="rounded-xl bg-white border border-outline-variant p-4 flex flex-col sm:flex-row gap-3">
        <input type="search" disabled placeholder="Cari kode, pelanggan, atau HP... (Aktif Tahap 6+)" class="flex-1 rounded-lg border border-outline-variant bg-surface-low px-3.5 py-2 text-sm text-on-surface-variant cursor-not-allowed">
        <select disabled class="rounded-lg border border-outline-variant bg-surface-low px-3.5 py-2 text-sm text-on-surface-variant cursor-not-allowed">
            <option>Semua Tahap</option>
        </select>
    </section>

    <section class="rounded-xl bg-white border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-low border-b border-outline-variant text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Kode Servis</th>
                        <th class="px-4 py-3">Pelanggan & Unit</th>
                        <th class="px-4 py-3">Teknisi</th>
                        <th class="px-4 py-3">Tahap Perbaikan</th>
                        <th class="px-4 py-3">Status Bayar</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold">SRV-2026-0061</td>
                        <td class="px-4 py-3">Andi Pratama — Samsung Galaxy A54 5G</td>
                        <td class="px-4 py-3">Fajar Nugroho (Senior)</td>
                        <td class="px-4 py-3"><x-status-badge variant="info" icon="troubleshoot" label="Proses Diagnosa" /></td>
                        <td class="px-4 py-3">Belum Dibayar</td>
                        <td class="px-4 py-3 space-x-2">
                            <a href="{{ route('admin.servis.diagnosa') }}" class="text-xs font-semibold text-primary hover:underline">Detail</a>
                            <a href="{{ route('admin.servis.struk-awal') }}" class="text-xs font-semibold text-on-surface-variant hover:underline">Struk Awal</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold">SRV-2026-0045</td>
                        <td class="px-4 py-3">Rina Wijaya — Apple iPhone 13</td>
                        <td class="px-4 py-3">Hendra Wijaya (Master)</td>
                        <td class="px-4 py-3"><x-status-badge variant="warning" icon="pending_actions" label="Persetujuan" /></td>
                        <td class="px-4 py-3">Belum Dibayar</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.servis.persetujuan') }}" class="text-xs font-semibold text-primary hover:underline">Detail</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold">SRV-2026-0042</td>
                        <td class="px-4 py-3">Andi Pratama — Samsung Galaxy A54 5G</td>
                        <td class="px-4 py-3">Fajar Nugroho (Senior)</td>
                        <td class="px-4 py-3"><x-status-badge variant="info" icon="build" label="Proses Perbaikan" /></td>
                        <td class="px-4 py-3">DP</td>
                        <td class="px-4 py-3 space-x-2">
                            <a href="{{ route('admin.servis.perbaikan-qc') }}" class="text-xs font-semibold text-primary hover:underline">Detail</a>
                            <a href="{{ route('admin.servis.part-tambahan') }}" class="text-xs font-semibold text-warning hover:underline">Part Tambahan</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold">SRV-2026-0052</td>
                        <td class="px-4 py-3">Dedi Kurniawan — Xiaomi Redmi Note 12</td>
                        <td class="px-4 py-3">Fajar Nugroho (Senior)</td>
                        <td class="px-4 py-3"><x-status-badge variant="secondary" icon="inventory_2" label="Penyerahan Unit" /></td>
                        <td class="px-4 py-3">DP</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.servis.penyerahan') }}" class="text-xs font-semibold text-primary hover:underline">Pelunasan</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold">SRV-2026-0058</td>
                        <td class="px-4 py-3">Siti Aminah — Samsung Galaxy S24</td>
                        <td class="px-4 py-3">Bagas Saputra (Junior)</td>
                        <td class="px-4 py-3"><x-status-badge variant="error" icon="cancel" label="Perbaikan Batal" /></td>
                        <td class="px-4 py-3">Belum Dibayar</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.servis.batal') }}" class="text-xs font-semibold text-primary hover:underline">Struk Batal</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>
