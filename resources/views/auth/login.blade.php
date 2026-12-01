<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-semibold text-on-surface">Masuk ke Akun</h1>
        <p class="mt-1 text-sm text-on-surface-variant">Gunakan email dan password yang terdaftar.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-on-surface">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                placeholder="nama@contoh.com"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="block text-sm font-semibold text-on-surface">Password</label>
            <div class="relative mt-1">
                <input
                    id="password"
                    name="password"
                    :type="show ? 'text' : 'password'"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password Anda"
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

        <div class="flex items-center">
            <input
                id="remember_me"
                type="checkbox"
                name="remember"
                class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary/20"
            >
            <label for="remember_me" class="ms-2 text-sm text-on-surface-variant">Ingat saya</label>
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white transition duration-120 hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            Masuk
        </button>

        <p class="text-center text-sm text-on-surface-variant">
            Pelanggan baru?
            <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline">Daftar di sini</a>
        </p>
    </form>
</x-guest-layout>
