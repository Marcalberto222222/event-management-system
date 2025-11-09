@extends('layouts.organizer')

@section('title', 'Organizer Dashboard')

@section('content')

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Welcome back, {{ Auth::user()->name }}! 👋</h1>
    <p class="text-gray-600 mt-1">{{ $organization->name ?? 'Your Organization' }}</p>
</div>

<!-- Statistics Cards - Top Row -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- Card 1: Upcoming Events -->
    <div class="bg-gradient-to-br from-teal-500 to-teal-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">📅</div>
            <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">Active</div>
        </div>
        <div class="text-4xl font-bold mb-2">{{ $upcomingEventsCount }}</div>
        <div class="text-teal-100 text-sm font-medium">Upcoming Events</div>
        <a href="{{ route('organizer.my-events') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            Manage →
        </a>
    </div>

    <!-- Card 2: Total Registrations -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">👥</div>
            <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">Total</div>
        </div>
        <div class="text-4xl font-bold mb-2">{{ $totalRegistrations }}</div>
        <div class="text-blue-100 text-sm font-medium">Total Registrations</div>
        <a href="{{ route('organizer.reports') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            View reports →
        </a>
    </div>

    <!-- Card 3: Pending Certificates -->
    <div class="bg-gradient-to-br from-orange-500 to-orange-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">🎓</div>
            @if($pendingCertificates > 0)
                <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">Pending</div>
            @endif
        </div>
        <div class="text-4xl font-bold mb-2">{{ $pendingCertificates }}</div>
        <div class="text-orange-100 text-sm font-medium">Students to Certificate</div>
        <a href="{{ route('organizer.my-events') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            Process now →
        </a>
    </div>

    <!-- Card 4: My Organization -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">🏢</div>
            <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">Profile</div>
        </div>
        <div class="text-xl font-bold mb-2 truncate">{{ Str::limit($organization->name ?? 'Organization', 20) }}</div>
        <div class="text-purple-100 text-sm font-medium">Organization Profile</div>
        <a href="{{ route('organizer.organization') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            Edit profile →
        </a>
    </div>

</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    
    <!-- Registration Trends Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">📈 Registration Trends</h3>
            <span class="text-xs text-gray-500">Top 5 Events</span>
        </div>
        <div style="height: 250px;">
            <canvas id="registrationTrendChart"></canvas>
        </div>
    </div>

    <!-- Attendance Rate Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">📊 Event Performance</h3>
            <span class="text-xs text-gray-500">Attendance Rate</span>
        </div>
        <div style="height: 250px;">
            <canvas id="attendanceChart"></canvas>
        </div>
    </div>

</div>

<!-- Upcoming Events Section -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100">
    <div class="p-6 border-b border-gray-100">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">🗓️ Your Upcoming Events</h2>
            <a href="{{ route('organizer.create-event') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm shadow hover:shadow-lg transition">
                + Create New Event
            </a>
        </div>
    </div>

    <div class="p-6">
        @if($upcomingEvents->count() > 0)
            <div class="space-y-4">
                @foreach($upcomingEvents as $event)
                    <div class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-md transition">
                        <!-- Event Date Badge -->
                        <div class="flex-shrink-0 text-center bg-gradient-to-br from-teal-500 to-teal-600 text-white rounded-lg p-3 shadow">
                            <div class="text-xs font-semibold uppercase">{{ $event->event_date->format('M') }}</div>
                            <div class="text-2xl font-bold">{{ $event->event_date->format('d') }}</div>
                        </div>

                        <!-- Event Details -->
                        <div class="flex-1">
                            <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $event->title }}</h3>
                            <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $event->event_date->format('g:i A') }}
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    {{ $event->registrations->count() }} registered
                                </span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex-shrink-0 flex gap-2">
                            <a href="{{ route('organizer.event-details', $event->id) }}" 
                               class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 font-medium text-sm transition">
                                View Details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">📅</div>
                <p class="text-gray-500 text-lg mb-2">No upcoming events</p>
                <p class="text-gray-400 text-sm mb-6">Create your first event to get started!</p>
                <a href="{{ route('organizer.create-event') }}" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium shadow-lg hover:shadow-xl transition">
                    Create Your First Event
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Registration Trend Chart
const trendCtx = document.getElementById('registrationTrendChart');
if (trendCtx) {
    new Chart(trendCtx.getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($eventNames ?? ['Event 1', 'Event 2', 'Event 3', 'Event 4', 'Event 5']) !!},
            datasets: [{
                label: 'Registrations',
                data: {!! json_encode($eventRegistrations ?? [25, 18, 30, 15, 22]) !!},
                backgroundColor: 'rgba(20, 184, 166, 0.8)',
                borderColor: 'rgb(20, 184, 166)',
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: 'rgba(20, 184, 166, 1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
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

// Attendance Rate Chart
const attendanceCtx = document.getElementById('attendanceChart');
if (attendanceCtx) {
    new Chart(attendanceCtx.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Attended', 'Registered (Not Attended)', 'Available Slots'],
            datasets: [{
                data: {!! json_encode($attendanceData ?? [60, 20, 20]) !!},
                backgroundColor: [
                    'rgba(34, 197, 94, 0.9)',
                    'rgba(249, 115, 22, 0.9)',
                    'rgba(209, 213, 219, 0.9)'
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