<x-app-layout>
    <x-slot name="header">Item Details</x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div><h4 class="text-sm font-medium text-gray-500">Item Code</h4><p class="mt-1 text-gray-900">{{ $itemMaster->item_code }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Name</h4><p class="mt-1 text-gray-900">{{ $itemMaster->name }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Foreign Name</h4><p class="mt-1 text-gray-900">{{ $itemMaster->foreign_name ?? '-' }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Item Group</h4><p class="mt-1 text-gray-900">{{ $itemMaster->item_group }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Unit of Measure</h4><p class="mt-1 text-gray-900">{{ $itemMaster->unit_of_measure }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Part Number</h4><p class="mt-1 text-gray-900">{{ $itemMaster->part_number ?? '-' }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Inventory Item</h4><p class="mt-1 text-gray-900">{{ $itemMaster->inventory_item ? 'Yes' : 'No' }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Status</h4>
                <p class="mt-1"><span class="px-2 py-1 text-xs rounded-full {{ $itemMaster->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ $itemMaster->is_active ? 'Active' : 'Inactive' }}</span></p>
            </div>
            <div><h4 class="text-sm font-medium text-gray-500">Preferred Vendor</h4><p class="mt-1 text-gray-900">{{ $itemMaster->preferredVendor->name ?? '-' }}</p></div>
        </div>
        <div class="flex items-center justify-between mt-6 pt-6 border-t">
            <a href="{{ route('item-master.index') }}" class="text-gray-600 hover:text-gray-900">Back to List</a>
            <a href="{{ route('item-master.edit', $itemMaster) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 transition">Edit</a>
        </div>
    </div>
</x-app-layout>
