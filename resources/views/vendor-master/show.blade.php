<x-app-layout>
    <x-slot name="header">Vendor Details</x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div><h4 class="text-sm font-medium text-gray-500">Vendor Code</h4><p class="mt-1 text-gray-900">{{ $vendorMaster->vendor_code }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Name</h4><p class="mt-1 text-gray-900">{{ $vendorMaster->name }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Group</h4><p class="mt-1 text-gray-900">{{ $vendorMaster->group }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Currency</h4><p class="mt-1 text-gray-900">{{ $vendorMaster->currency }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Address</h4><p class="mt-1 text-gray-900">{{ $vendorMaster->address ?? '-' }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Liable to VAT</h4><p class="mt-1 text-gray-900">{{ $vendorMaster->liable_to_vat ? 'Yes' : 'No' }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Tax Number</h4><p class="mt-1 text-gray-900">{{ $vendorMaster->tax_number ?? '-' }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Status</h4>
                <p class="mt-1"><span class="px-2 py-1 text-xs rounded-full {{ $vendorMaster->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ $vendorMaster->is_active ? 'Active' : 'Inactive' }}</span></p>
            </div>
            <div><h4 class="text-sm font-medium text-gray-500">Contact Person</h4><p class="mt-1 text-gray-900">{{ $vendorMaster->contact_person_name ?? '-' }}</p></div>
            <div><h4 class="text-sm font-medium text-gray-500">Contact Title</h4><p class="mt-1 text-gray-900">{{ $vendorMaster->contact_person_title ?? '-' }}</p></div>
        </div>
        <div class="flex items-center justify-between mt-6 pt-6 border-t">
            <a href="{{ route('vendor-master.index') }}" class="text-gray-600 hover:text-gray-900">Back to List</a>
            <a href="{{ route('vendor-master.edit', $vendorMaster) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 transition">Edit</a>
        </div>
    </div>
</x-app-layout>
