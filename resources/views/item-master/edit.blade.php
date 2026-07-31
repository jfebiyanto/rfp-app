<x-app-layout>
    <x-slot name="header">Edit Item</x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('item-master.update', $itemMaster) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="item_code" value="Item Code *" />
                    <x-text-input id="item_code" class="block mt-1 w-full" type="text" name="item_code" :value="old('item_code', $itemMaster->item_code)" required />
                    <x-input-error :messages="$errors->get('item_code')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="name" value="Item Name *" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $itemMaster->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="foreign_name" value="Foreign Name" />
                    <x-text-input id="foreign_name" class="block mt-1 w-full" type="text" name="foreign_name" :value="old('foreign_name', $itemMaster->foreign_name)" />
                    <x-input-error :messages="$errors->get('foreign_name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="item_group" value="Item Group *" />
                    <select id="item_group" name="item_group" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        @foreach(['Spareparts','Fluids','Services','Engines'] as $g)
                            <option value="{{ $g }}" {{ (old('item_group', $itemMaster->item_group) === $g) ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('item_group')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="unit_of_measure" value="Unit of Measure *" />
                    <x-text-input id="unit_of_measure" class="block mt-1 w-full" type="text" name="unit_of_measure" :value="old('unit_of_measure', $itemMaster->unit_of_measure)" required />
                    <x-input-error :messages="$errors->get('unit_of_measure')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="part_number" value="Part Number" />
                    <x-text-input id="part_number" class="block mt-1 w-full" type="text" name="part_number" :value="old('part_number', $itemMaster->part_number)" />
                    <x-input-error :messages="$errors->get('part_number')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="preferred_vendor_id" value="Preferred Vendor" />
                    <select id="preferred_vendor_id" name="preferred_vendor_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <option value="">-- Select Vendor --</option>
                        @foreach($vendors as $v)
                            <option value="{{ $v->id }}" {{ (old('preferred_vendor_id', $itemMaster->preferred_vendor_id) == $v->id) ? 'selected' : '' }}>{{ $v->vendor_code }} - {{ $v->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('preferred_vendor_id')" class="mt-2" />
                </div>
                <div class="flex items-center mt-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="inventory_item" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" {{ old('inventory_item', $itemMaster->inventory_item) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-600">Inventory Item</span>
                    </label>
                </div>
                <div class="flex items-center mt-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" {{ old('is_active', $itemMaster->is_active) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-600">Active</span>
                    </label>
                </div>
            </div>
            <div class="flex items-center justify-end mt-6 space-x-4">
                <a href="{{ route('item-master.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <x-primary-button>Update Item</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
