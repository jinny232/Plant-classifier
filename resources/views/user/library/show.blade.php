<x-app-layout>
    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-5xl mx-auto px-6 lg:px-8">

            <a href="{{ route('library.index') }}" class="inline-flex items-center text-green-600 font-bold mb-8 hover:translate-x-1 transition-transform">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Library
            </a>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
                <div class="rounded-[3rem] overflow-hidden shadow-2xl shadow-green-100">
                    @if($plant->image)
                        <img src="{{ asset('storage/' . $plant->image) }}" class="w-full h-auto object-cover">
                    @else
                        <div class="aspect-square bg-green-50 flex items-center justify-center text-6xl">🌱</div>
                    @endif
                </div>

                <div>
                    <span class="bg-green-100 text-green-700 text-xs font-black px-4 py-2 rounded-full uppercase tracking-widest">
                        {{ $plant->category->name }}
                    </span>

                    <h1 class="text-5xl font-black text-gray-900 mt-4 mb-2">{{ $plant->name }}</h1>
                    <p class="text-xl italic text-gray-400 font-medium mb-8">
                        {{ $plant->detail->scientific_name ?? 'Species name unavailable' }}
                    </p>

                    <div class="space-y-8">
                        <section>
                            <h3 class="text-lg font-bold text-green-900 uppercase tracking-wider mb-3">About this Plant</h3>
                            <p class="text-gray-600 leading-relaxed text-lg">
                                {{ $plant->detail->description ?? 'No description provided for this species.' }}
                            </p>
                        </section>

                        @if($plant->detail->harvest_info)
                        <section class="bg-yellow-50 p-8 rounded-[2rem] border border-yellow-100">
                            <h3 class="text-lg font-bold text-yellow-800 uppercase tracking-wider mb-2">Harvesting Tip</h3>
                            <p class="text-yellow-900 leading-relaxed">
                                {{ $plant->detail->harvest_info }}
                            </p>
                        </section>
                        @endif

                        <div class="pt-6">
                            <a href="{{ route('plant.identify') }}" class="inline-block bg-green-600 text-white font-bold px-10 py-4 rounded-2xl hover:bg-green-700 transition shadow-lg shadow-green-200">
                                Identify a Similar Plant
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
