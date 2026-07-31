<nav class="w-64 bg-white border-r border-gray-200 min-h-screen flex flex-col">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-200">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
            <x-application-logo class="block h-8 w-auto fill-current text-gray-800" />
            <span class="text-xl font-bold text-gray-800">rfp-app</span>
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 py-4 space-y-1">
        <a href="{{ route('dashboard') }}"
           class="flex items-center px-6 py-3 text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-gray-900 border-r-4 border-blue-500' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
        </a>

        <a href="{{ route('purchase-requests.index') }}"
           class="flex items-center px-6 py-3 text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition {{ request()->routeIs('purchase-requests.*') ? 'bg-gray-100 text-gray-900 border-r-4 border-blue-500' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Purchase Requests
        </a>

        @if(Auth::user()->is_admin)
            <div class="pt-4 pb-2">
                <div class="px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Master Data</div>
            </div>

            <a href="{{ route('vendor-master.index') }}"
               class="flex items-center px-6 py-3 text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition {{ request()->routeIs('vendor-master.*') ? 'bg-gray-100 text-gray-900 border-r-4 border-blue-500' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Vendor Master
            </a>

            <a href="{{ route('item-master.index') }}"
               class="flex items-center px-6 py-3 text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition {{ request()->routeIs('item-master.*') ? 'bg-gray-100 text-gray-900 border-r-4 border-blue-500' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Item Master
            </a>

            <div class="pt-4 pb-2">
                <div class="px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administration</div>
            </div>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center px-6 py-3 text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition {{ request()->routeIs('admin.users.*') ? 'bg-gray-100 text-gray-900 border-r-4 border-blue-500' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21v-1a6 6 0 00-3-5.197" />
                </svg>
                Manage Users
            </a>

            <a href="{{ route('admin.integration.index') }}"
               class="flex items-center px-6 py-3 text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition {{ request()->routeIs('admin.integration.*') ? 'bg-gray-100 text-gray-900 border-r-4 border-blue-500' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                </svg>
                Integration Config
            </a>
        @endif
    </div>

    <!-- User Info / Logout -->
    <div class="p-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600 truncate">{{ Auth::user()->email }}</div>
        </div>
    </div>
</nav>
