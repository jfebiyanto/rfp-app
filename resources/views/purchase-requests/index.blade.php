<x-app-layout>
    <x-slot name="header">
        Purchase Requests
    </x-slot>

    <div class="mb-4">
        <a href="{{ route('purchase-requests.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
            + New Purchase Request
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">Requester</th>
                    <th class="px-6 py-3">Department</th>
                    <th class="px-6 py-3">Items</th>
                    <th class="px-6 py-3">Urgency</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Created</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchaseRequests as $pr)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $pr->requester }}</td>
                        <td class="px-6 py-4">{{ $pr->department }}</td>
                        <td class="px-6 py-4">{{ $pr->items->count() }} item(s)</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($pr->urgency_level === 'Critical') bg-red-100 text-red-800
                                @elseif($pr->urgency_level === 'High') bg-orange-100 text-orange-800
                                @elseif($pr->urgency_level === 'Moderate') bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800 @endif">
                                {{ $pr->urgency_level }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($pr->status === 'approved') bg-green-100 text-green-800
                                @elseif($pr->status === 'rejected') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucfirst($pr->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $pr->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('purchase-requests.show', $pr) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                            @if($pr->status === 'pending')
                                <a href="{{ route('purchase-requests.edit', $pr) }}" class="text-yellow-600 hover:text-yellow-900 mr-2">Edit</a>
                                @if(Auth::user()->is_admin)
                                    <form method="POST" action="{{ route('purchase-requests.approve', $pr) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 mr-2">Approve</button>
                                    </form>
                                    <a href="{{ route('purchase-requests.show', $pr) }}" class="text-red-600 hover:text-red-900">Reject</a>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No purchase requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $purchaseRequests->links() }}
    </div>
</x-app-layout>
