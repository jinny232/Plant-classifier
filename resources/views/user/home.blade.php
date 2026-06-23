<x-app-layout>
    <div class="py-12 bg-green-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-5xl font-extrabold text-green-900 mb-4">Harvest Garden</h1>
                <p class="text-xl text-green-700 font-medium">Identify, Learn, and Grow your collection.</p>
            </div>
<div class="max-w-4xl mx-auto px-6 -mt-8 relative z-10">
    <div class="bg-white p-4 rounded-[2.5rem] shadow-xl border border-gray-100">
        <form action="{{ route('library.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-grow">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search for 'Tomato', 'Aloe Vera', or 'Basil'..."
                       class="block w-full pl-12 pr-4 py-4 bg-gray-50 border-transparent rounded-2xl focus:ring-green-500 focus:bg-white focus:border-green-500 transition">
            </div>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-10 py-4 rounded-2xl font-bold transition duration-300 shadow-lg shadow-green-100">
                Search Species
            </button>
        </form>
    </div>
</div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="bg-white p-8 rounded-3xl shadow-lg border-b-4 border-green-500 hover:scale-105 transition-transform">
                    <div class="text-4xl mb-4">📸</div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Search by Image</h2>
                    <p class="text-gray-600 mb-6">Upload a photo to classify your plant instantly.</p>
                    <a href="{{ route('plant.identify') }}" class="bg-green-600 text-white px-6 py-2 rounded-full font-bold inline-block">Start Identifying</a>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-lg border-b-4 border-emerald-500 hover:scale-105 transition-transform">
                    <div class="text-4xl mb-4">🌿</div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Harvest Library</h2>
                    <p class="text-gray-600 mb-6">Browse our database and filter by category.</p>
                    <a href="{{ route('library.index') }}" class="bg-emerald-600 text-white px-6 py-2 rounded-full font-bold inline-block">View Library</a>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-lg border-b-4 border-teal-500 hover:scale-105 transition-transform">
                    <div class="text-4xl mb-4">📚</div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Read or View</h2>
                    <p class="text-gray-600 mb-6">Explore our collection of gardening books and PDFs.</p>
                    <a href="#" class="bg-teal-600 text-white px-6 py-2 rounded-full font-bold inline-block">Browse Books</a>
                </div>

            </div>

            <div class="mt-16">
                <h3 class="text-2xl font-bold text-green-900 mb-6">Recently Added</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($featuredPlants as $plant)
                        <div class="bg-white rounded-xl shadow overflow-hidden flex items-center p-4">
                            <img src="{{ asset('storage/' . $plant->detail->image_path) }}" class="w-20 h-20 object-cover rounded-lg mr-4">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $plant->name }}</h4>
                                <a href="{{ route('plant.detail', $plant->id) }}" class="text-green-600 text-sm">View Details</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
