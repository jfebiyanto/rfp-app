<x-app-layout>
    <x-slot name="header">Vendor Master</x-slot>

    <div class="mb-4">
        <a href="{{ route('vendor-master.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">+ New Vendor</a>
    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">Code</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Group</th>
                    <th class="px-6 py-3">Currency</th>
                    <th class="px-6 py-3">VAT</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vendors as $v)
                    <tr class="bg-white border-b hover:bg-gray-50 {{ !$v->is_active ? 'opacity-60' : '' }}">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $v->vendor_code }}</td>
                        <td class="px-6 py-4">{{ $v->name }}</td>
                        <td class="px-6 py-4">{{ $v->group }}</td>
                        <td class="px-6 py-4">{{ $v->currency }}</td>
                        <td class="px-6 py-4">{{ $v->liable_to_vat ? 'Yes' : 'No' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $v->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $v->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('vendor-master.show', $v) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                            <a href="{{ route('vendor-master.edit', $v) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-4 text-center">No vendors found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $vendors->links() }}</div>
</x-app-layout>
