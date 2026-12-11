<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-950 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="sm:rounded-2xl">
                <div class="p-6 text-amber-950">
                    {{ __("Selamat Datang di Woodify Furniture!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
