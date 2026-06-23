<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-6">

            <div class="bg-white rounded-[3rem] shadow-xl overflow-hidden border border-gray-100">
                <div class="bg-green-600 p-8 text-center text-white">
                    <h1 class="text-3xl font-black">Analysis Complete!</h1>
                    <p class="text-green-100 mt-2">Here is what our AI found in your garden.</p>
                </div>

                <div class="p-8 md:p-12 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div class="space-y-4">
                        <h3 class="text-gray-400 font-bold uppercase tracking-widest text-xs">Your Upload</h3>
                        <div class="rounded-[2rem] overflow-hidden shadow-lg border-4 border-gray-50">
                            <img src="{{ asset('storage/' . $result->uploaded_image_path) }}" class="w-full h-auto">
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <h3 class="text-gray-400 font-bold uppercase tracking-widest text-xs">Predicted Species</h3>
                            <p class="text-5xl font-black text-green-900 mt-2">{{ $result->result_label }}</p>
                        </div>

                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-bold text-gray-600">AI Confidence</span>
                                <span class="text-sm font-black text-green-600">{{ number_format($result->confidence_score * 100, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-4">
                                <div class="bg-green-500 h-4 rounded-full transition-all duration-1000"
                                     style="width: {{ $result->confidence_score * 100 }}%"></div>
                            </div>
                        </div>

                        <div class="pt-6 flex flex-col gap-3">
                            <a href="{{ route('plant.identify') }}" class="text-center bg-gray-900 text-white px-8 py-4 rounded-2xl font-bold hover:bg-black transition">
                                Try Another Photo
                            </a>
                            <a href="{{ route('library.index') }}" class="text-center text-green-700 font-bold py-2">
                                Browse Library Guides
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-center text-gray-400 text-xs mt-8 px-12">
                * Our AI models are highly accurate but can sometimes make mistakes. Always consult a professional before consuming or handling unfamiliar plants.
            </p>
        </div>
    </div>
</x-app-layout>
