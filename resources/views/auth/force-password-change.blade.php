<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-semibold text-on-surface">Wajib Ganti Password</h1>
        <p class="mt-1 text-sm text-on-surface-variant">
            Demi keamanan akun Anda, ganti password sementara sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.force.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div x-data="{ show: false }">
            <label for="password" class="block text-sm font-semibold text-on-surface">Password Baru</label>
            <div class="relative mt-1">
                <input
                    id="password"
                    name="password"
                    :type="show ? 'text' : 'password'"
                    required
                    autofocus
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="block w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 pr-16 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
                <button
                    type="button"
                    @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 text-xs font-semibold text-on-surface-variant hover:text-primary"
                    x-text="show ? 'Sembunyi' : 'Lihat'"
                ></button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-on-surface">Konfirmasi Password Baru</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Ulangi password baru"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white transition duration-120 hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            Simpan Password Baru
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm font-medium text-on-surface-variant hover:text-on-surface underline">
            Keluar dari akun
        </button>
    </form>
</x-guest-layout>
