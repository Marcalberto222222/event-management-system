<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    
    <div class="flex h-screen">
        
        <!-- Left Sidebar -->
        <aside class="w-64 bg-gray-800 text-white flex flex-col">
            <div class="p-6">
                <h2 class="text-2xl font-bold">EventHub</h2>
                <p class="text-sm text-gray-400">Organizer Portal</p>
            </div>

            <nav class="flex-1 px-4">
    <a href="{{ route('organizer.dashboard') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('organizer.dashboard') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        📊 Dashboard
    </a>
    <a href="{{ route('organizer.my-events') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('organizer.my-events') || request()->routeIs('organizer.event-details') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        📅 My Events
    </a>
    <a href="{{ route('organizer.create-event') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('organizer.create-event') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        ➕ Create New Event
    </a>
    <a href="{{ route('organizer.reports') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('organizer.reports') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        📊 Reports
    </a>
    <a href="{{ route('organizer.organization') }}" 
       class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('organizer.organization') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
        🏢 My Organization
    </a>
</nav>

            <div class="p-4 border-t border-gray-700">
                <div class="flex items-center mb-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400">Organizer</p>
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