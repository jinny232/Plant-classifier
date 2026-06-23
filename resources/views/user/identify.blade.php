<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-800 leading-tight">
            {{ __('Identify Your Plant') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 text-center">

                <div class="mb-6">
                    <div class="text-6xl mb-4">📸</div>
                    <h1 class="text-2xl font-bold text-gray-900">Plant Classifier</h1>
                    <p class="text-gray-600">Upload a clear photo of the plant leaves or flowers for the best result.</p>
                </div>

                <form action="{{ route('plant.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="border-2 border-dashed border-green-200 rounded-xl p-10 bg-green-50">
                        <input type="file" name="plant_image" id="plant_image" class="hidden" onchange="updateFileName()" required>
                        <label for="plant_image" class="cursor-pointer">
                            <span class="bg-green-600 text-white px-6 py-2 rounded-full font-bold hover:bg-green-700 transition">
                                Select Image
                            </span>
                        </label>
                        <p id="file-name" class="mt-4 text-sm text-gray-500">No file chosen</p>
                    </div>

                    @error('plant_image')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-black transition">
                        Identify Plant
                    </button>
                </form>

            </div>
        </div>
    </div>

    <script>
        function updateFileName() {
            const input = document.getElementById('plant_image');
            const display = document.getElementById('file-name');
            display.innerText = input.files[0] ? input.files[0].name : "No file chosen";
        }
    </script>
</x-app-layout>
