<x-app-layout>
    <x-slot name="header">
        Purchase Request Details
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="text-sm font-medium text-gray-500">Requester</h4>
                <p class="mt-1 text-gray-900">{{ $purchaseRequest->requester }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Department</h4>
                <p class="mt-1 text-gray-900">{{ $purchaseRequest->department }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Urgency Level</h4>
                <p class="mt-1">
                    <span class="px-2 py-1 text-xs rounded-full
                        @if($purchaseRequest->urgency_level === 'Critical') bg-red-100 text-red-800
                        @elseif($purchaseRequest->urgency_level === 'High') bg-orange-100 text-orange-800
                        @elseif($purchaseRequest->urgency_level === 'Moderate') bg-yellow-100 text-yellow-800
                        @else bg-green-100 text-green-800 @endif">
                        {{ $purchaseRequest->urgency_level }}
                    </span>
                </p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Status</h4>
                <p class="mt-1">
                    <span class="px-2 py-1 text-xs rounded-full
                        @if($purchaseRequest->status === 'approved') bg-green-100 text-green-800
                        @elseif($purchaseRequest->status === 'rejected') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800 @endif">
                        {{ ucfirst($purchaseRequest->status) }}
                    </span>
                </p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Request Date</h4>
                <p class="mt-1 text-gray-900">{{ $purchaseRequest->request_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Required Date</h4>
                <p class="mt-1 text-gray-900">{{ $purchaseRequest->required_date->format('Y-m-d') }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Created By</h4>
                <p class="mt-1 text-gray-900">{{ $purchaseRequest->creator->name }}</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-500">Approved By</h4>
                <p class="mt-1 text-gray-900">{{ $purchaseRequest->approver->name ?? '-' }}</p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="mt-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Item Details</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500 border">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 border">#</th>
                            <th class="px-4 py-3 border">Part Number</th>
                            <th class="px-4 py-3 border">Part Name</th>
                            <th class="px-4 py-3 border">Quantity</th>
                            <th class="px-4 py-3 border">Info Price</th>
                            <th class="px-4 py-3 border">Preferred Vendor</th>
                            <th class="px-4 py-3 border">Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchaseRequest->items as $idx => $item)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 border">{{ $idx + 1 }}</td>
                                <td class="px-4 py-3 border font-medium text-gray-900">{{ $item->part_number }}</td>
                                <td class="px-4 py-3 border">{{ $item->part_name }}</td>
                                <td class="px-4 py-3 border">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 border">{{ $item->info_price ? 'Rp ' . number_format($item->info_price, 2) : '-' }}</td>
                                <td class="px-4 py-3 border">{{ $item->preferred_vendor ?? '-' }}</td>
                                <td class="px-4 py-3 border">{{ $item->sub_total ? 'Rp ' . number_format($item->sub_total, 2) : '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($purchaseRequest->rejection_reason)
            <div class="mt-6 p-4 bg-red-50 rounded-lg">
                <h4 class="text-sm font-medium text-red-800">Rejection Reason</h4>
                <p class="mt-1 text-red-600">{{ $purchaseRequest->rejection_reason }}</p>
            </div>
        @endif

        <div class="flex items-center justify-between mt-6 pt-6 border-t">
            <a href="{{ route('purchase-requests.index') }}" class="text-gray-600 hover:text-gray-900">Back to List</a>
            <div class="flex space-x-2">
                @if($purchaseRequest->status === 'pending')
                    <a href="{{ route('purchase-requests.edit', $purchaseRequest) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 transition">Edit</a>
                    @if(Auth::user()->is_admin)
                        <form method="POST" action="{{ route('purchase-requests.approve', $purchaseRequest) }}" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition">Approve</button>
                        </form>
                        <button type="button" onclick="document.getElementById('reject-form').classList.toggle('hidden')" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">Reject</button>
                    @endif
                @endif
            </div>
        </div>

        @if($purchaseRequest->status === 'pending' && Auth::user()->is_admin)
            <div id="reject-form" class="hidden mt-4 p-4 bg-red-50 rounded-lg">
                <form method="POST" action="{{ route('purchase-requests.reject', $purchaseRequest) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="rejection_reason" class="block text-sm font-medium text-red-800">Rejection Reason</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-red-300 focus:ring focus:ring-red-200 focus:ring-opacity-50" required></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">Confirm Reject</button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</x-app-layout>
