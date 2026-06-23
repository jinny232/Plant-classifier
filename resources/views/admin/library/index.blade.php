<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-800 leading-tight">
            {{ __('Harvest Library') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow-sm mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <form action="{{ route('library') }}" method="GET" class="flex items-center gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Filter by Category</label>
                        <select name="category" onchange="this.form.submit()" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                            <option value="">All Plants</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <div class="text-sm text-gray-500">
                    Showing {{ $plants->count() }} results
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($plants as $plant)
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 hover:shadow-lg transition-shadow">
                        <div class="h-48 bg-gray-200">
                            @if($plant->detail && $plant->detail->image_path)
                                <img src="{{ asset('storage/' . $plant->detail->image_path) }}" alt="{{ $plant->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full text-gray-400">No Image</div>
                            @endif
                        </div>

                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900">{{ $plant->name }}</h3>
                            <p class="text-sm italic text-gray-500 mb-2">{{ $plant->scientific_name }}</p>
                            <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full uppercase font-semibold">
                                {{ $plant->category->name }}
                            </span>

                            <div class="mt-4">
                                <a href="{{ route('plant.detail', $plant->id) }}" class="text-green-600 hover:text-green-800 font-medium text-sm">
                                    View Details &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10 bg-white rounded-lg">
                        <p class="text-gray-500">No plants found in this category.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $plants->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
