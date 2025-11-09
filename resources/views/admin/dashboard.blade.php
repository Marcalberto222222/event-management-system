@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard 👑</h1>
    <p class="text-gray-600 mt-1">System Overview & Management</p>
</div>

<!-- Statistics Cards - Top Row -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- Card 1: Total Users -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">👥</div>
            <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">Active</div>
        </div>
        <div class="text-4xl font-bold mb-2">{{ $totalUsers }}</div>
        <div class="text-blue-100 text-sm font-medium">Total Users</div>
        <a href="{{ route('admin.users') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            Manage →
        </a>
    </div>

    <!-- Card 2: Organizers -->
    <div class="bg-gradient-to-br from-green-500 to-green-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">🏢</div>
            <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">Total</div>
        </div>
        <div class="text-4xl font-bold mb-2">{{ $totalOrganizers }}</div>
        <div class="text-green-100 text-sm font-medium">Organizers</div>
        <a href="{{ route('admin.organizers') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            View all →
        </a>
    </div>

    <!-- Card 3: Total Events -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">📅</div>
            <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">All Time</div>
        </div>
        <div class="text-4xl font-bold mb-2">{{ $totalEvents }}</div>
        <div class="text-purple-100 text-sm font-medium">Total Events</div>
        <a href="{{ route('admin.events') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            View all →
        </a>
    </div>

    <!-- Card 4: Active Today -->
    <div class="bg-gradient-to-br from-orange-500 to-orange-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">⚡</div>
            @if($activeEventsToday > 0)
                <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">Live</div>
            @endif
        </div>
        <div class="text-4xl font-bold mb-2">{{ $activeEventsToday }}</div>
        <div class="text-orange-100 text-sm font-medium">Events Today</div>
        <a href="{{ route('admin.events') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            View details →
        </a>
    </div>

</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    
    <!-- User Growth Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">📈 User Growth (2025)</h3>
            <span class="text-xs text-gray-500">Monthly</span>
        </div>
        <div style="height: 250px;">
            <canvas id="userGrowthChart"></canvas>
        </div>
    </div>

    <!-- Events Distribution Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">📊 Event Status</h3>
            <span class="text-xs text-gray-500">Distribution</span>
        </div>
        <div style="height: 250px;">
            <canvas id="eventStatusChart"></canvas>
        </div>
    </div>

</div>

<!-- Two Column Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    
    <!-- Recent Users -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">👤 Recent Users</h3>
        </div>
        <div class="divide-y">
            @foreach($recentUsers as $user)
                <div class="p-4 hover:bg-gray-50 flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-900">{{ $user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $user->email }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-medium
                        @if($user->role === 'super_admin') bg-red-100 text-red-800
                        @elseif($user->role === 'organizer') bg-blue-100 text-blue-800
                        @else bg-green-100 text-green-800
                        @endif">
                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                    </span>
                </div>
            @endforeach
        </div>
        <div class="p-4 border-t border-gray-100 text-center">
            <a href="{{ route('admin.users') }}" class="text-blue-600 hover:underline text-sm font-medium">
                View All Users →
            </a>
        </div>
    </div>

    <!-- Recent Events -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">📅 Recent Events</h3>
        </div>
        <div class="divide-y">
            @foreach($recentEvents as $event)
                <div class="p-4 hover:bg-gray-50">
                    <p class="font-medium text-gray-900">{{ $event->title }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ $event->organization->name }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $event->event_date->format('M d, Y') }}</p>
                </div>
            @endforeach
        </div>
        <div class="p-4 border-t border-gray-100 text-center">
            <a href="{{ route('admin.events') }}" class="text-blue-600 hover:underline text-sm font-medium">
                View All Events →
            </a>
        </div>
    </div>

</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// User Growth Chart
const userGrowthCtx = document.getElementById('userGrowthChart');
if (userGrowthCtx) {
    new Chart(userGrowthCtx.getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [
                {
                    label: 'Students',
                    data: {!! json_encode($monthlyStudents ?? [10, 15, 22, 28, 35, 42, 50, 58, 65, 72, 80, 85]) !!},
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: 'rgb(34, 197, 94)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                },
                {
                    label: 'Organizers',
                    data: {!! json_encode($monthlyOrganizers ?? [2, 3, 4, 5, 6, 8, 9, 10, 12, 13, 15, 16]) !!},
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: 'rgb(59, 130, 246)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Event Status Chart
const eventStatusCtx = document.getElementById('eventStatusChart');
if (eventStatusCtx) {
    new Chart(eventStatusCtx.getContext('2d'), {
        type: 'pie',
        data: {
            labels: ['Published', 'Completed', 'Cancelled', 'Draft'],
            datasets: [{
                data: {!! json_encode($eventStatusData ?? [45, 30, 5, 10]) !!},
                backgroundColor: [
                    'rgba(34, 197, 94, 0.9)',
                    'rgba(59, 130, 246, 0.9)',
                    'rgba(239, 68, 68, 0.9)',
                    'rgba(156, 163, 175, 0.9)'
                ],
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        },
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1
                }
            }
        }
    });
}
</script>

@endsection