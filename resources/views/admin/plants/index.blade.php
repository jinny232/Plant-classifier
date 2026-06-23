<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-green-900 leading-tight">
                {{ __('Plant Inventory') }}
            </h2>
            <a href="{{ route('admin.plants.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-xl font-bold transition shadow-md">
                + Add New Species
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold rounded-r-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-[2.5rem] border border-gray-100">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Preview</th>
                            <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Common Name</th>
                            <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Category</th>
                            <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Scientific Name</th>
                            <th class="px-6 py-4 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($plants as $plant)
                            <tr class="hover:bg-green-50/30 transition">
                                <td class="px-6 py-4">
                                    @if($plant->image)
                                        <img src="{{ asset('storage/' . $plant->image) }}" class="w-12 h-12 rounded-xl object-cover shadow-sm">
                                    @else
                                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-xl">🌱</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-800">{{ $plant->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-black rounded-full uppercase">
                                        {{ $plant->category->name ?? 'Uncategorized' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm italic text-gray-500">
                                    {{ $plant->detail->scientific_name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.plants.edit', $plant->id) }}" class="text-blue-500 hover:text-blue-700 font-bold text-sm">Edit</a>

                                    <form action="{{ route('admin.plants.destroy', $plant->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600 font-bold text-sm" onclick="return confirm('Are you sure you want to delete this plant?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <p class="text-gray-400 font-medium text-lg">Your library is empty. Start by adding your first plant!</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                {{ $plants->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
