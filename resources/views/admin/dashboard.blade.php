<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-green-900 leading-tight">
            {{ __('Admin Control Center') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="text-gray-500 font-bold uppercase tracking-widest text-xs">Total Species</p>
                        <h3 class="text-5xl font-black text-green-600 mt-2">{{ $plantCount }}</h3>
                    </div>
                    <span class="absolute -right-4 -bottom-4 text-9xl opacity-5">🌱</span>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="text-gray-500 font-bold uppercase tracking-widest text-xs">Categories</p>
                        <h3 class="text-5xl font-black text-emerald-600 mt-2">{{ $categoryCount }}</h3>
                    </div>
                    <span class="absolute -right-4 -bottom-4 text-9xl opacity-5">📁</span>
                </div>


            </div>

            <div class="bg-white p-10 rounded-[3rem] shadow-sm border border-gray-100">
                <h3 class="text-xl font-black text-gray-900 mb-6">Quick Management</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('admin.plants.create') }}" class="flex items-center justify-center p-4 bg-green-50 text-green-700 rounded-2xl font-bold hover:bg-green-100 transition">
                        Add New Plant
                    </a>
                    <a href="{{ route('admin.plants.index') }}" class="flex items-center justify-center p-4 bg-gray-50 text-gray-700 rounded-2xl font-bold hover:bg-gray-100 transition">
                        View All Plants
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center justify-center p-4 bg-emerald-50 text-emerald-700 rounded-2xl font-bold hover:bg-emerald-100 transition">
                        Manage Categories
                    </a>
                    <a href="{{ route('admin.logs') }}" class="flex items-center justify-center p-4 bg-blue-50 text-blue-700 rounded-2xl font-bold hover:bg-blue-100 transition">
                        System Logs
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
