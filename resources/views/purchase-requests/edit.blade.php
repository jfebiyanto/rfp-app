<x-app-layout>
    <x-slot name="header">
        Edit Purchase Request
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('purchase-requests.update', $purchaseRequest) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Requester -->
                <div>
                    <x-input-label for="requester" value="Requester" />
                    <x-text-input id="requester" class="block mt-1 w-full" type="text" name="requester" :value="old('requester', $purchaseRequest->requester)" required />
                    <x-input-error :messages="$errors->get('requester')" class="mt-2" />
                </div>

                <!-- Department -->
                <div>
                    <x-input-label for="department" value="Department" />
                    <x-text-input id="department" class="block mt-1 w-full" type="text" name="department" :value="old('department', $purchaseRequest->department)" required />
                    <x-input-error :messages="$errors->get('department')" class="mt-2" />
                </div>

                <!-- Urgency Level -->
                <div>
                    <x-input-label for="urgency_level" value="Urgency Level" />
                    <select id="urgency_level" name="urgency_level" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        @foreach(['Low', 'Moderate', 'High', 'Critical'] as $level)
                            <option value="{{ $level }}" {{ (old('urgency_level', $purchaseRequest->urgency_level) === $level) ? 'selected' : '' }}>{{ $level }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('urgency_level')" class="mt-2" />
                </div>

                <!-- Request Date -->
                <div>
                    <x-input-label for="request_date" value="Request Date" />
                    <x-text-input id="request_date" class="block mt-1 w-full" type="date" name="request_date" :value="old('request_date', $purchaseRequest->request_date->format('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('request_date')" class="mt-2" />
                </div>

                <!-- Required Date -->
                <div>
                    <x-input-label for="required_date" value="Required Date" />
                    <x-text-input id="required_date" class="block mt-1 w-full" type="date" name="required_date" :value="old('required_date', $purchaseRequest->required_date->format('Y-m-d'))" required />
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
                        @foreach(old('items', $purchaseRequest->items) as $idx => $item)
                            @php $itemObj = is_object($item) ? $item : null; @endphp
                            <tr class="item-row">
                                <td class="px-4 py-2 border">
                                    <select name="items[{{ $idx }}][item_master_id]" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 item-select" onchange="populateItem(this, {{ $idx }})">
                                        <option value="">-- Select Item --</option>
                                        @foreach($items as $im)
                                            <option value="{{ $im->id }}" data-name="{{ $im->name }}" data-part="{{ $im->part_number }}" {{ (old('items.'.$idx.'.item_master_id', $itemObj->item_master_id ?? '') == $im->id) ? 'selected' : '' }}>{{ $im->item_code }} - {{ $im->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-2 border">
                                    <x-text-input class="block w-full part-number" type="text" name="items[{{ $idx }}][part_number]" value="{{ $item['part_number'] ?? $item->part_number }}" required />
                                </td>
                                <td class="px-4 py-2 border">
                                    <x-text-input class="block w-full part-name" type="text" name="items[{{ $idx }}][part_name]" value="{{ $item['part_name'] ?? $item->part_name }}" required />
                                </td>
                                <td class="px-4 py-2 border">
                                    <x-text-input class="block w-full" type="number" name="items[{{ $idx }}][quantity]" value="{{ $item['quantity'] ?? $item->quantity }}" required min="1" />
                                </td>
                                <td class="px-4 py-2 border">
                                    <x-text-input class="block w-full" type="number" step="0.01" name="items[{{ $idx }}][info_price]" value="{{ $item['info_price'] ?? $item->info_price }}" />
                                </td>
                                <td class="px-4 py-2 border">
                                    <select name="items[{{ $idx }}][vendor_id]" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                        <option value="">-- Select Vendor --</option>
                                        @foreach($vendors as $v)
                                            <option value="{{ $v->id }}" {{ (old('items.'.$idx.'.vendor_id', $itemObj->vendor_id ?? '') == $v->id) ? 'selected' : '' }}>{{ $v->vendor_code }} - {{ $v->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-2 border">
                                    <x-text-input class="block w-full" type="number" step="0.01" name="items[{{ $idx }}][sub_total]" value="{{ $item['sub_total'] ?? $item->sub_total }}" />
                                </td>
                                <td class="px-4 py-2 border text-center">
                                    <button type="button" onclick="this.closest('tr').remove()" class="text-red-600 hover:text-red-900 text-xs">Remove</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="button" id="add-item-btn" class="mb-6 px-4 py-2 text-sm bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 transition">
                + Add Item
            </button>

            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ route('purchase-requests.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <x-primary-button>Update Purchase Request</x-primary-button>
            </div>
        </form>
    </div>

    <script>
        function populateItem(select, idx) {
            const option = select.options[select.selectedIndex];
            const row = select.closest('tr');
            if (option && option.value) {
                row.querySelector('.part-number').value = option.dataset.part || '';
                row.querySelector('.part-name').value = option.dataset.name || '';
            }
        }

        var itemIndex = {{ count(old('items', $purchaseRequest->items)) }};
        document.getElementById('add-item-btn').addEventListener('click', function() {
            var tbody = document.getElementById('items-table-body');
            var firstRow = tbody.querySelector('tr');
            var newRow = firstRow.cloneNode(true);
            var idx = itemIndex;
            newRow.querySelectorAll('[name]').forEach(function(el) {
                el.name = el.name.replace(/\[\d+\]/, '[' + idx + ']');
                el.value = '';
                if (el.tagName === 'SELECT') el.selectedIndex = 0;
            });
            tbody.appendChild(newRow);
            itemIndex++;
        });
    </script>
</x-app-layout>
