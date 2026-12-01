<x-admin-layout title="Manajemen Akun — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Manajemen Akun</h1>
    </x-slot>

    <x-slot name="headerActions">
        <button type="button" disabled class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">
            <span class="material-symbols-outlined text-base" aria-hidden="true">person_add</span>
            <span>Tambah Akun (Aktif Tahap 5)</span>
        </button>
    </x-slot>

    <x-prototype-notice message="Data Contoh (Sementara) — Akun memakai Email (tanpa username), nomor WhatsApp wajib untuk Pelanggan, dan Jabatan (Junior/Senior/Master) untuk Teknisi." />

    <section class="rounded-xl bg-white border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-low border-b border-outline-variant text-xs font-semibold text-on-surface-variant">
                    <tr>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Jabatan Teknisi</th>
                        <th class="px-4 py-3">No. WhatsApp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    <tr>
                        <td class="px-4 py-3 font-semibold">Hendra Wijaya</td>
                        <td class="px-4 py-3 font-mono text-xs">hendra@hidayah.test</td>
                        <td class="px-4 py-3">Teknisi</td>
                        <td class="px-4 py-3">Master</td>
                        <td class="px-4 py-3">0812-1111-2222</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-semibold">Fajar Nugroho</td>
                        <td class="px-4 py-3 font-mono text-xs">fajar@hidayah.test</td>
                        <td class="px-4 py-3">Teknisi</td>
                        <td class="px-4 py-3">Senior</td>
                        <td class="px-4 py-3">0812-3333-4444</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 font-semibold">Andi Pratama</td>
                        <td class="px-4 py-3 font-mono text-xs">andi@contoh.com</td>
                        <td class="px-4 py-3">Pelanggan</td>
                        <td class="px-4 py-3">—</td>
                        <td class="px-4 py-3">0821-4455-6677</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>
