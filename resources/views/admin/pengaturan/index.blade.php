<x-admin-layout title="Pengaturan Persentase — Admin HidayahService">
    <x-slot name="header">
        <h1 class="text-xl font-bold text-on-surface">Pengaturan Persentase</h1>
    </x-slot>

    <x-prototype-notice message="Data Contoh (Sementara) — Nilai awal: Jasa 35% (dari total harga jual part disetujui), Komisi Teknisi 75% / Layanan 25%, KR 20/80, KB 50/50, KK 0/100. Perubahan hanya berlaku untuk servis baru." />

    <form class="flex flex-col gap-6">
        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">Biaya Jasa & Pembagian Komisi</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Persentase Jasa (%)</label>
                    <input type="number" disabled value="35" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                    <span class="text-xs text-on-surface-variant">Dari total harga jual part yang disetujui.</span>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Komisi Teknisi (%)</label>
                    <input type="number" disabled value="75" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface">Komisi Layanan / Toko (%)</label>
                    <input type="number" disabled value="25" class="mt-1 block w-full rounded-lg border border-outline-variant bg-surface-low px-3 py-2 text-sm">
                </div>
            </div>
        </article>

        <article class="rounded-xl bg-white border border-outline-variant p-6 flex flex-col gap-4">
            <h2 class="text-base font-semibold text-on-surface">Pembagian Beban Label Kerugian (KR, KB, KK)</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="rounded-lg border border-outline-variant p-4 space-y-2">
                    <h3 class="font-semibold">KR — Kelalaian Ringan</h3>
                    <p class="text-xs text-on-surface-variant">Teknisi 20% / Layanan 80%</p>
                </div>
                <div class="rounded-lg border border-outline-variant p-4 space-y-2">
                    <h3 class="font-semibold">KB — Kelalaian Berat</h3>
                    <p class="text-xs text-on-surface-variant">Teknisi 50% / Layanan 50%</p>
                </div>
                <div class="rounded-lg border border-outline-variant p-4 space-y-2">
                    <h3 class="font-semibold">KK — Kecelakaan Kerja</h3>
                    <p class="text-xs text-on-surface-variant">Teknisi 0% / Layanan 100%</p>
                </div>
            </div>
        </article>

        <div class="flex justify-end">
            <button type="button" disabled class="px-5 py-2.5 rounded-lg bg-primary/50 text-on-primary text-sm font-semibold cursor-not-allowed">
                Simpan Pengaturan (Aktif Tahap 5)
            </button>
        </div>
    </form>
</x-admin-layout>
