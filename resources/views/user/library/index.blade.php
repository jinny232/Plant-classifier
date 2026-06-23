<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Harvest Library') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-10 bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h1 class="text-4xl font-black text-green-900 tracking-tight">Plant Gallery</h1>
                    <p class="text-gray-500 font-medium">Browse our collection of verified plant species.</p>
                </div>

                <form action="{{ route('library.index') }}" method="GET" class="flex items-center gap-3 w-full md:w-auto">
                    <select name="category" class="w-full md:w-64 rounded-2xl border-gray-200 text-gray-600 focus:ring-green-500 focus:border-green-500 px-4 py-3">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-2xl font-bold transition-all shadow-lg shadow-green-100">
                        Filter
                    </button>
                </form>
            </div>

            @if($plants->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($plants as $plant)
                        <div class="bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 group border border-gray-50 overflow-hidden">
                            <div class="relative h-64 overflow-hidden">
                                @if($plant->image)
                                    <img src="{{ asset('storage/' . $plant->image) }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                @else
                                    <div class="w-full h-full bg-green-50 flex items-center justify-center">
                                        <span class="text-green-200 text-5xl">🌱</span>
                                    </div>
                                @endif

                                <div class="absolute top-5 left-5">
                                    <span class="bg-white/90 backdrop-blur-md text-green-700 text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-sm">
                                        {{ $plant->category->name ?? 'General' }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-8">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-green-600 transition">{{ $plant->name }}</h3>
                                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-4">
                                    {{ $plant->detail->scientific_name ?? 'Species Unknown' }}
                                </p>

                                <p class="text-gray-500 text-sm line-clamp-2 leading-relaxed mb-6">
                                    {{ $plant->detail->description ?? 'No detailed description found for this plant.' }}
                                </p>

                                <div class="pt-6 border-t border-gray-50">
                                    <a href="{{ route('library.show', $plant->id) }}"
                                       class="flex items-center justify-center w-full bg-gray-50 hover:bg-green-600 hover:text-white text-green-700 font-bold py-3 rounded-2xl transition-all duration-300">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-16">
                    {{ $plants->links() }}
                </div>
            @else
                <div class="bg-white rounded-[3rem] p-24 text-center border border-dashed border-gray-200">
                    <h2 class="text-3xl font-black text-gray-800 mb-2">The Garden is Empty</h2>
                    <a href="{{ route('library.index') }}" class="text-green-600 font-bold">Show All Plants</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
