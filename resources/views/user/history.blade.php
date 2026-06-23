<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-black text-gray-900 mb-8">Your Scanning History</h2>

        <div class="bg-white rounded-[2rem] shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-4 font-bold text-gray-600">Image</th>
                        <th class="px-6 py-4 font-bold text-gray-600">Result</th>
                        <th class="px-6 py-4 font-bold text-gray-600">Confidence</th>
                        <th class="px-6 py-4 font-bold text-gray-600">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($history as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <img src="{{ asset('storage/'.$item->uploaded_image_path) }}" class="w-12 h-12 rounded-lg object-cover">
                        </td>
                        <td class="px-6 py-4 font-bold">{{ $item->result_label }}</td>
                        <td class="px-6 py-4 text-green-600 font-medium">{{ number_format($item->confidence_score * 100) }}%</td>
                        <td class="px-6 py-4 text-gray-400 text-sm">{{ $item->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $history->links() }}
        </div>
    </div>
</x-app-layout>
