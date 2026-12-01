<x-admin-layout title="Kategori HP — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Kategori HP (Platform → Merk → Tipe)</h1>
    </x-slot>

    <x-prototype-notice />

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <h2 class="text-base font-semibold text-on-surface">1. Platform</h2>
            <ul class="divide-y divide-outline-variant text-sm">
                <li class="py-2.5 flex items-center justify-between font-semibold">
                    <span>Android</span>
                    <span class="text-xs text-on-surface-variant">4 Merk</span>
                </li>
                <li class="py-2.5 flex items-center justify-between font-semibold">
                    <span>iOS</span>
                    <span class="text-xs text-on-surface-variant">1 Merk</span>
                </li>
            </ul>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-on-surface">2. Merk</h2>
                <button type="button" disabled class="px-2.5 py-1 rounded-lg bg-primary/50 text-on-primary text-xs font-semibold cursor-not-allowed">Tambah Merk</button>
            </div>
            <ul class="divide-y divide-outline-variant text-sm">
                <li class="py-2.5 flex items-center justify-between">
                    <span>Samsung</span>
                    <button type="button" disabled class="text-xs font-semibold text-warning cursor-not-allowed">Nonaktifkan</button>
                </li>
                <li class="py-2.5 flex items-center justify-between">
                    <span>Xiaomi</span>
                    <button type="button" disabled class="text-xs font-semibold text-warning cursor-not-allowed">Nonaktifkan</button>
                </li>
                <li class="py-2.5 flex items-center justify-between text-on-surface-variant">
                    <span>BlackBerry (Nonaktif)</span>
                    <button type="button" disabled class="text-xs font-semibold text-primary cursor-not-allowed">Aktifkan</button>
                </li>
            </ul>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-5 flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-on-surface">3. Tipe (Samsung)</h2>
                <button type="button" disabled class="px-2.5 py-1 rounded-lg bg-primary/50 text-on-primary text-xs font-semibold cursor-not-allowed">Tambah Tipe</button>
            </div>
            <ul class="divide-y divide-outline-variant text-sm">
                <li class="py-2.5">Galaxy A54 5G</li>
                <li class="py-2.5">Galaxy S24</li>
                <li class="py-2.5">Galaxy S24 Ultra</li>
            </ul>
        </article>
    </section>
</x-admin-layout>
