<x-app-layout>
    <x-slot name="header">
        Integration Configuration
    </x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('admin.integration.update') }}">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Integration Hub URL -->
                <div>
                    <x-input-label for="integration_hub_url" value="Integration Hub URL" />
                    <x-text-input id="integration_hub_url" class="block mt-1 w-full" type="url" name="integration_hub_url" :value="old('integration_hub_url', $configs['integration_hub_url'] ?? '')" placeholder="https://example.com/api" />
                    <x-input-error :messages="$errors->get('integration_hub_url')" class="mt-2" />
                    <p class="mt-1 text-sm text-gray-500">The base URL for the Integration Hub API.</p>
                </div>

                <!-- Schedule Interval -->
                <div>
                    <x-input-label for="schedule_interval" value="Schedule Interval (Cron Expression)" />
                    <x-text-input id="schedule_interval" class="block mt-1 w-full" type="text" name="schedule_interval" :value="old('schedule_interval', $configs['schedule_interval'] ?? '')" placeholder="*/5 * * * *" />
                    <x-input-error :messages="$errors->get('schedule_interval')" class="mt-2" />
                    <p class="mt-1 text-sm text-gray-500">Cron expression for the integration schedule (e.g., <code>*/5 * * * *</code> for every 5 minutes).</p>
                </div>

                <!-- Username -->
                <div>
                    <x-input-label for="username" value="Username" />
                    <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username', $configs['username'] ?? '')" placeholder="Enter username" />
                    <x-input-error :messages="$errors->get('username')" class="mt-2" />
                    <p class="mt-1 text-sm text-gray-500">Username for Integration Hub authentication.</p>
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" value="Password" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" placeholder="Enter new password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    <p class="mt-1 text-sm text-gray-500">
                        Password for Integration Hub authentication. Leave blank to keep the current password.
                        @if($hasPassword)
                            <span class="text-green-600 font-medium">(A password is currently saved.)</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end mt-8 space-x-4">
                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <x-primary-button>Save Configuration</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
