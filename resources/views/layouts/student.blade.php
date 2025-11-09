<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    
    <div class="flex h-screen">
        
        <!-- Left Sidebar -->
        <aside class="w-64 bg-gray-800 text-white flex flex-col">
            <div class="p-6">
                <h2 class="text-2xl font-bold">EventHub</h2>
                <p class="text-sm text-gray-400">Student Portal</p>
            </div>

            <nav class="flex-1 px-4">
                <a href="{{ route('student.dashboard') }}" 
                   class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('student.dashboard') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('home') }}" 
                   class="flex items-center px-4 py-3 mb-2 rounded hover:bg-gray-700">
                    🏠 Browse Events
                </a>
                <a href="{{ route('student.my-events') }}" 
                   class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('student.my-events') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
                    📝 My Registered Events
                </a>
                <a href="{{ route('student.attendance') }}" 
                   class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('student.attendance') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
                    ✅ Attendance History
                </a>
                <a href="{{ route('student.certificates') }}" 
                   class="flex items-center px-4 py-3 mb-2 rounded {{ request()->routeIs('student.certificates') ? 'bg-blue-600' : 'hover:bg-gray-700' }}">
                    🎓 My Certificates
                </a>
            </nav>

            <div class="p-4 border-t border-gray-700">
                <div class="flex items-center mb-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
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