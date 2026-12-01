<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-on-surface leading-tight">
            Dashboard Pelanggan
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-outline-variant overflow-hidden shadow-sm sm:rounded-xl">
                <div class="p-6 text-on-surface">
                    Selamat datang di Portal Pelanggan HidayahService, {{ Auth::user()->name }}.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
