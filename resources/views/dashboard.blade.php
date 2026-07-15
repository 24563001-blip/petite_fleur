<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Admin Catering</h3>
                <p class="mb-4">Selamat datang! Silakan kelola menu di sini.</p>
                <a href="{{ route('menus.index') }}" class="btn btn-primary" style="background: blue; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">
                    Buka Manajemen Menu
                </a>
            </div>
        </div>
    </div>
</x-app-layout>