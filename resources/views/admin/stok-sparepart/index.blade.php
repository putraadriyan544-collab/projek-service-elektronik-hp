<x-admin-layout title="Stok Sparepart — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Stok Sparepart</h1>
    </x-slot>

    <x-slot name="headerActions">
        <button type="button" disabled class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">
            <span class="material-symbols-outlined text-base" aria-hidden="true">add</span>
            <span>Tambah Sparepart (Aktif Tahap 6)</span>
        </button>
    </x-slot>

    <x-prototype-notice />

    <section class="rounded-xl bg-white border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-low border-b border-outline-variant text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Nama Sparepart</th>
                        <th class="px-4 py-3">Tipe HP Cocok</th>
                        <th class="px-4 py-3">Harga Beli</th>
                        <th class="px-4 py-3">Harga Jual</th>
                        <th class="px-4 py-3">Jumlah Stok</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    <tr>
                        <td class="px-4 py-3 font-semibold">LCD AMOLED Galaxy A54</td>
                        <td class="px-4 py-3">Samsung Galaxy A54 5G</td>
                        <td class="px-4 py-3 tabular-nums">Rp 650.000</td>
                        <td class="px-4 py-3 tabular-nums">Rp 850.000</td>
                        <td class="px-4 py-3 font-semibold text-warning tabular-nums">2</td>
                        <td class="px-4 py-3"><button type="button" disabled class="text-xs font-semibold text-on-surface-variant cursor-not-allowed">Ubah</button></td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-semibold">Baterai Samsung A54</td>
                        <td class="px-4 py-3">Samsung Galaxy A54 5G</td>
                        <td class="px-4 py-3 tabular-nums">Rp 180.000</td>
                        <td class="px-4 py-3 tabular-nums">Rp 280.000</td>
                        <td class="px-4 py-3 font-semibold text-success tabular-nums">8</td>
                        <td class="px-4 py-3"><button type="button" disabled class="text-xs font-semibold text-on-surface-variant cursor-not-allowed">Ubah</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>
