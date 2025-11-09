<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    
    <div class="flex h-screen">
        
        <!-- Left Sidebar -->
        <aside class="w-64 bg-gray-800 text-white flex flex-col">
            <div class="p-6">
                <h2 class="text-2xl font-bold">EventHub</h2>
                <p class="text-sm text-gray-400">Super Admin</p>
            </div>

            <nav class="flex-1 px-4">
    <a href="{{ route('admin.dashboard') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        📊 Dashboard
    </a>
    <a href="{{ route('admin.users') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('admin.users') || request()->routeIs('admin.create-user') || request()->routeIs('admin.edit-user') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        👥 User Management
    </a>
    <!-- REMOVE THIS ORGANIZERS LINK -->
    {{-- <a href="{{ route('admin.organizers') }}" ...>🏢 Organizers</a> --}}
    
    <a href="{{ route('admin.events') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('admin.events') || request()->routeIs('admin.event-details') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        📅 All Events
    </a>
    <a href="{{ route('admin.cancellation-requests') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('admin.cancellation-requests') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        ⚠️ Cancellations
        @php
            $pendingCount = App\Models\EventCancellation::where('status', 'pending')->count();
        @endphp
        @if($pendingCount > 0)
            <span class="ml-2 px-2 py-1 bg-red-500 text-white rounded-full text-xs">{{ $pendingCount }}</span>
        @endif
    </a>
    <a href="{{ route('admin.reports') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('admin.reports') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        📊 Reports
    </a>
    <a href="{{ route('admin.audit-trail') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('admin.audit-trail') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        📋 Audit Trail
    </a>
</nav>
            <div class="p-4 border-t border-gray-700">
                <div class="flex items-center mb-3">
                    <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center mr-3">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400">Super Admin</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-gray-700">
                        🚪 Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-900">@yield('title', 'Dashboard')</h1>
            </header>

            <!-- Content Area -->
            <div class="p-6">
                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

    </div>

</body>
</html>