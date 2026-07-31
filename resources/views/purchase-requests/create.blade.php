<x-app-layout>
    <x-slot name="header">
        Create Purchase Request
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('purchase-requests.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Requester -->
                <div>
                    <x-input-label for="requester" value="Requester" />
                    <x-text-input id="requester" class="block mt-1 w-full" type="text" name="requester" :value="old('requester')" required />
                    <x-input-error :messages="$errors->get('requester')" class="mt-2" />
                </div>

                <!-- Department -->
                <div>
                    <x-input-label for="department" value="Department" />
                    <x-text-input id="department" class="block mt-1 w-full" type="text" name="department" :value="old('department')" required />
                    <x-input-error :messages="$errors->get('department')" class="mt-2" />
                </div>

                <!-- Urgency Level -->
                <div>
                    <x-input-label for="urgency_level" value="Urgency Level" />
                    <select id="urgency_level" name="urgency_level" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <option value="Low" {{ old('urgency_level') === 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Moderate" {{ old('urgency_level') === 'Moderate' ? 'selected' : '' }}>Moderate</option>
                        <option value="High" {{ old('urgency_level') === 'High' ? 'selected' : '' }}>High</option>
                        <option value="Critical" {{ old('urgency_level') === 'Critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                    <x-input-error :messages="$errors->get('urgency_level')" class="mt-2" />
                </div>

                <!-- Request Date -->
                <div>
                    <x-input-label for="request_date" value="Request Date" />
                    <x-text-input id="request_date" class="block mt-1 w-full" type="date" name="request_date" :value="old('request_date', date('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('request_date')" class="mt-2" />
                </div>

                <!-- Required Date -->
                <div>
                    <x-input-label for="required_date" value="Required Date" />
                    <x-text-input id="required_date" class="block mt-1 w-full" type="date" name="required_date" :value="old('required_date')" required />
                    <x-input-error :messages="$errors->get('required_date')" class="mt-2" />
                </div>
            </div>

            <!-- Items Table -->
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Item Details</h3>
            <div class="overflow-x-auto mb-4">
                <table class="w-full text-sm text-left text-gray-500 border">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 border">Item</th>
                            <th class="px-4 py-3 border">Part Number</th>
                            <th class="px-4 py-3 border">Part Name</th>
                            <th class="px-4 py-3 border">Qty</th>
                            <th class="px-4 py-3 border">Info Price</th>
                            <th class="px-4 py-3 border">Vendor</th>
                            <th class="px-4 py-3 border">Sub Total</th>
                            <th class="px-4 py-3 border w-20">Action</th>
                        </tr>
                    </thead>
                    <tbody id="items-table-body">
                        <tr class="item-row">
                            <td class="px-4 py-2 border">
                                <select name="items[0][item_master_id]" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" onchange="populateItem(this, 0)">
                                    <option value="">-- Select Item --</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" data-name="{{ $item->name }}" data-part="{{ $item->part_number }}" data-vendor="{{ $item->preferredVendor->name ?? '' }}" {{ old('items.0.item_master_id') == $item->id ? 'selected' : '' }}>{{ $item->item_code }} - {{ $item->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('items.0.item_master_id')" class="mt-1" />
                            </td>
                            <td class="px-4 py-2 border">
                                <x-text-input class="block w-full part-number" type="text" name="items[0][part_number]" value="{{ old('items.0.part_number') }}" required />
                                <x-input-error :messages="$errors->get('items.0.part_number')" class="mt-1" />
                            </td>
                            <td class="px-4 py-2 border">
                                <x-text-input class="block w-full part-name" type="text" name="items[0][part_name]" value="{{ old('items.0.part_name') }}" required />
                                <x-input-error :messages="$errors->get('items.0.part_name')" class="mt-1" />
                            </td>
                            <td class="px-4 py-2 border">
                                <x-text-input class="block w-full" type="number" name="items[0][quantity]" value="{{ old('items.0.quantity') }}" required min="1" />
                                <x-input-error :messages="$errors->get('items.0.quantity')" class="mt-1" />
                            </td>
                            <td class="px-4 py-2 border">
                                <x-text-input class="block w-full" type="number" step="0.01" name="items[0][info_price]" value="{{ old('items.0.info_price') }}" />
                                <x-input-error :messages="$errors->get('items.0.info_price')" class="mt-1" />
                            </td>
                            <td class="px-4 py-2 border">
                                <select name="items[0][vendor_id]" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <option value="">-- Select Vendor --</option>
                                    @foreach($vendors as $v)
                                        <option value="{{ $v->id }}" {{ old('items.0.vendor_id') == $v->id ? 'selected' : '' }}>{{ $v->vendor_code }} - {{ $v->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('items.0.vendor_id')" class="mt-1" />
                            </td>
                            <td class="px-4 py-2 border">
                                <x-text-input class="block w-full" type="number" step="0.01" name="items[0][sub_total]" value="{{ old('items.0.sub_total') }}" />
                                <x-input-error :messages="$errors->get('items.0.sub_total')" class="mt-1" />
                            </td>
                            <td class="px-4 py-2 border text-center">
                                <button type="button" onclick="this.closest('tr').remove()" class="text-red-600 hover:text-red-900 text-xs">Remove</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="button" id="add-item-btn" class="mb-6 px-4 py-2 text-sm bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 transition">
                + Add Item
            </button>

            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ route('purchase-requests.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <x-primary-button>Create Purchase Request</x-primary-button>
            </div>
        </form>
    </div>

    <script>
        function populateItem(select) {
            var option = select.options[select.selectedIndex];
            var row = select.closest('tr');
            if (option && option.value) {
                row.querySelector('.part-number').value = option.getAttribute('data-part') || '';
                row.querySelector('.part-name').value = option.getAttribute('data-name') || '';
            }
        }

        var itemIndex = 1;
        document.getElementById('add-item-btn').addEventListener('click', function() {
            var tbody = document.getElementById('items-table-body');
            var firstRow = tbody.querySelector('tr');
            var newRow = firstRow.cloneNode(true);

            // Update name attributes with new index
            var idx = itemIndex;
            newRow.querySelectorAll('[name]').forEach(function(el) {
                el.name = el.name.replace('[0]', '[' + idx + ']');
                el.value = '';
                if (el.tagName === 'SELECT') el.selectedIndex = 0;
            });

            tbody.appendChild(newRow);
            itemIndex++;
        });
    </script>
</x-app-layout>
