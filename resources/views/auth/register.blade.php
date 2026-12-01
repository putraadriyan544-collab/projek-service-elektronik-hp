<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-semibold text-on-surface">Daftar Akun Pelanggan</h1>
        <p class="mt-1 text-sm text-on-surface-variant">Lengkapi data diri untuk memantau progres servis HP Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-on-surface">Nama Lengkap</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Contoh: Dewi Lestari"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-on-surface">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                placeholder="nama@contoh.com"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="whatsapp" class="block text-sm font-semibold text-on-surface">Nomor WhatsApp</label>
            <input
                id="whatsapp"
                name="whatsapp"
                type="tel"
                value="{{ old('whatsapp') }}"
                required
                autocomplete="tel"
                placeholder="08xxxxxxxxxx"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <x-input-error :messages="$errors->get('whatsapp')" class="mt-1.5" />
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="block text-sm font-semibold text-on-surface">Password</label>
            <div class="relative mt-1">
                <input
                    id="password"
                    name="password"
                    :type="show ? 'text' : 'password'"
                    required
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
            <label for="password_confirmation" class="block text-sm font-semibold text-on-surface">Konfirmasi Password</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Ulangi password"
                class="mt-1 block w-full rounded-lg border border-outline-variant bg-white px-3.5 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
            >
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button
            type="submit"
            class="w-full rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white transition duration-120 hover:bg-primary-container focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            Daftar
        </button>

        <p class="text-center text-sm text-on-surface-variant">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
