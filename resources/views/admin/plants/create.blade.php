<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('admin.plants.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-10 rounded-[3rem] shadow-lg">
                @csrf
                <h2 class="text-3xl font-black text-gray-900 mb-8">Add New Species</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="font-bold text-gray-700">Plant Common Name</label>
                        <input type="text" name="name" class="w-full rounded-2xl border-gray-200" placeholder="e.g. Peppermint">
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold text-gray-700">Category</label>
                        <select name="category_id" class="w-full rounded-2xl border-gray-200">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold text-gray-700">Scientific Name</label>
                        <input type="text" name="scientific_name" class="w-full rounded-2xl border-gray-200" placeholder="e.g. Mentha balsamea">
                    </div>

                    <div class="space-y-2">
                        <label class="font-bold text-gray-700">Plant Photo</label>
                        <input type="file" name="image" class="w-full">
                    </div>
                </div>

                <div class="mt-6 space-y-2">
                    <label class="font-bold text-gray-700">Description</label>
                    <textarea name="description" rows="4" class="w-full rounded-2xl border-gray-200"></textarea>
                </div>

                <div class="mt-6 space-y-2">
                    <label class="font-bold text-gray-700">Harvesting Instructions</label>
                    <textarea name="harvest_info" rows="3" class="w-full rounded-2xl border-gray-200" placeholder="When and how to pick..."></textarea>
                </div>

                <div class="mt-10">
                    <button type="submit" class="w-full bg-green-600 text-white font-black py-4 rounded-2xl hover:bg-green-700 transition shadow-xl shadow-green-100">
                        Save Plant to Library
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
