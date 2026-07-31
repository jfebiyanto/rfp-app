<x-app-layout>
    <x-slot name="header">Edit Vendor</x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('vendor-master.update', $vendorMaster) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="vendor_code" value="Vendor Code *" />
                    <x-text-input id="vendor_code" class="block mt-1 w-full" type="text" name="vendor_code" :value="old('vendor_code', $vendorMaster->vendor_code)" required />
                    <x-input-error :messages="$errors->get('vendor_code')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="name" value="Vendor Name *" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $vendorMaster->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="group" value="Group *" />
                    <select id="group" name="group" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        @foreach(['General','Sparepart','Services'] as $g)
                            <option value="{{ $g }}" {{ (old('group', $vendorMaster->group) === $g) ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('group')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="currency" value="Currency *" />
                    <x-text-input id="currency" class="block mt-1 w-full" type="text" name="currency" :value="old('currency', $vendorMaster->currency)" required />
                    <x-input-error :messages="$errors->get('currency')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="address" value="Address" />
                    <textarea id="address" name="address" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">{{ old('address', $vendorMaster->address) }}</textarea>
                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="tax_number" value="Tax Number" />
                    <x-text-input id="tax_number" class="block mt-1 w-full" type="text" name="tax_number" :value="old('tax_number', $vendorMaster->tax_number)" />
                    <x-input-error :messages="$errors->get('tax_number')" class="mt-2" />
                </div>
                <div class="flex items-center mt-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="liable_to_vat" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" {{ old('liable_to_vat', $vendorMaster->liable_to_vat) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-600">Liable to VAT</span>
                    </label>
                </div>
                <div>
                    <x-input-label for="contact_person_name" value="Contact Person Name" />
                    <x-text-input id="contact_person_name" class="block mt-1 w-full" type="text" name="contact_person_name" :value="old('contact_person_name', $vendorMaster->contact_person_name)" />
                    <x-input-error :messages="$errors->get('contact_person_name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="contact_person_title" value="Contact Person Title" />
                    <x-text-input id="contact_person_title" class="block mt-1 w-full" type="text" name="contact_person_title" :value="old('contact_person_title', $vendorMaster->contact_person_title)" />
                    <x-input-error :messages="$errors->get('contact_person_title')" class="mt-2" />
                </div>
                <div class="flex items-center mt-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" {{ old('is_active', $vendorMaster->is_active) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-600">Active</span>
                    </label>
                </div>
            </div>
            <div class="flex items-center justify-end mt-6 space-x-4">
                <a href="{{ route('vendor-master.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <x-primary-button>Update Vendor</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
