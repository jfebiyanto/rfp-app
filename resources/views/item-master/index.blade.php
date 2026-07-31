<x-app-layout>
    <x-slot name="header">Item Master</x-slot>

    <div class="mb-4">
        <a href="{{ route('item-master.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">+ New Item</a>
    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">Code</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Group</th>
                    <th class="px-6 py-3">UOM</th>
                    <th class="px-6 py-3">Part #</th>
                    <th class="px-6 py-3">Inventory</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr class="bg-white border-b hover:bg-gray-50 {{ !$item->is_active ? 'opacity-60' : '' }}">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $item->item_code }}</td>
                        <td class="px-6 py-4">{{ $item->name }}</td>
                        <td class="px-6 py-4">{{ $item->item_group }}</td>
                        <td class="px-6 py-4">{{ $item->unit_of_measure }}</td>
                        <td class="px-6 py-4">{{ $item->part_number ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $item->inventory_item ? 'Yes' : 'No' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $item->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('item-master.show', $item) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                            <a href="{{ route('item-master.edit', $item) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-4 text-center">No items found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-app-layout>
