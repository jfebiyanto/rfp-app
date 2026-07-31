<x-app-layout>
    <x-slot name="header">
        Edit User
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="name" value="Name" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user->email)" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="department" value="Department" />
                    <x-text-input id="department" class="block mt-1 w-full" type="text" name="department" :value="old('department', $user->department)" />
                    <x-input-error :messages="$errors->get('department')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="New Password (leave blank to keep current)" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Confirm New Password" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex items-center mt-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_admin" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-600">Administrator</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end mt-6 space-x-4">
                <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <x-primary-button>Update User</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
