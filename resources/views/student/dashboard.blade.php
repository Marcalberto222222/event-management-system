@extends('layouts.student')

@section('title', 'Student Dashboard')

@section('content')

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Welcome back, {{ Auth::user()->name }}! 👋</h1>
    <p class="text-gray-600 mt-1">Here's what's happening with your events</p>
</div>

<!-- Statistics Cards - Top Row -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- Card 1: Registered Events -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">📝</div>
            <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">Active</div>
        </div>
        <div class="text-4xl font-bold mb-2">{{ $registeredCount }}</div>
        <div class="text-blue-100 text-sm font-medium">Registered Events</div>
        <a href="{{ route('student.my-events') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            View all →
        </a>
    </div>

    <!-- Card 2: Attended Events -->
    <div class="bg-gradient-to-br from-green-500 to-green-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">✅</div>
            <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">Total</div>
        </div>
        <div class="text-4xl font-bold mb-2">{{ $attendedCount }}</div>
        <div class="text-green-100 text-sm font-medium">Events Attended</div>
        <a href="{{ route('student.attendance') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            View history →
        </a>
    </div>

    <!-- Card 3: Available Certificates -->
    <div class="bg-gradient-to-br from-orange-500 to-orange-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">🎓</div>
            @if($availableCertificates > 0)
                <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">New!</div>
            @endif
        </div>
        <div class="text-4xl font-bold mb-2">{{ $availableCertificates }}</div>
        <div class="text-orange-100 text-sm font-medium">Certificates Available</div>
        <a href="{{ route('student.certificates') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            Claim now →
        </a>
    </div>

    <!-- Card 4: New Events -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition">
        <div class="flex items-center justify-between mb-4">
            <div class="text-4xl">🆕</div>
            <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1 text-sm">This Week</div>
        </div>
        <div class="text-4xl font-bold mb-2">{{ $newEventsThisWeek }}</div>
        <div class="text-purple-100 text-sm font-medium">New Events</div>
        <a href="{{ route('home') }}" class="inline-block mt-3 text-sm font-medium hover:underline">
            Browse events →
        </a>
    </div>

</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    
    <!-- Registration Timeline Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">📈 Registration Timeline</h3>
            <span class="text-xs text-gray-500">Last 12 Months</span>
        </div>
        <div style="height: 250px;">
            <canvas id="registrationChart"></canvas>
        </div>
    </div>

    <!-- Event Categories Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">📊 Event Categories</h3>
            <span class="text-xs text-gray-500">Distribution</span>
        </div>
        <div style="height: 250px;">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>

</div>

<!-- Upcoming Events Section -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100">
    <div class="p-6 border-b border-gray-100">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-900">🗓️ Upcoming Events</h2>
            @if($upcomingEvents->count() > 0)
                <a href="{{ route('student.my-events') }}" class="text-blue-600 hover:underline text-sm font-medium">
                    View All →
                </a>
            @endif
        </div>
    </div>

    <div class="p-6">
        @if($upcomingEvents->count() > 0)
            <div class="space-y-4">
                @foreach($upcomingEvents as $registration)
                    <div class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-md transition">
                        <!-- Event Date Badge -->
                        <div class="flex-shrink-0 text-center bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg p-3 shadow">
                            <div class="text-xs font-semibold uppercase">{{ $registration->event->event_date->format('M') }}</div>
                            <div class="text-2xl font-bold">{{ $registration->event->event_date->format('d') }}</div>
                        </div>

                        <!-- Event Details -->
                        <div class="flex-1">
                            <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $registration->event->title }}</h3>
                            <p class="text-sm text-gray-600 mb-2">
                                <span class="font-medium">{{ $registration->event->organization->name }}</span>
                            </p>
                            <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $registration->event->event_date->format('g:i A') }}
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    {{ $registration->event->location }}
                                </span>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="flex-shrink-0">
                            <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-xs font-bold">
                                ✓ Registered
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-6xl mb-4">📅</div>
                <p class="text-gray-500 text-lg mb-2">No upcoming events</p>
                <p class="text-gray-400 text-sm mb-6">Discover and register for exciting events!</p>
                <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium shadow-lg hover:shadow-xl transition">
                    Browse Available Events
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Registration Timeline Chart
const registrationCtx = document.getElementById('registrationChart');
if (registrationCtx) {
    new Chart(registrationCtx.getContext('2d'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Registered Events',
                data: {!! json_encode($monthlyRegistrations ?? [0, 1, 2, 1, 3, 2, 4, 3, 2, 5, 4, 3]) !!},
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: 'rgb(59, 130, 246)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 6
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
                    ticks: {
                        stepSize: 1
                    },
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

// Category Pie Chart
const categoryCtx = document.getElementById('categoryChart');
if (categoryCtx) {
    new Chart(categoryCtx.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($categoryLabels ?? ['Workshop', 'Seminar', 'Conference']) !!},
            datasets: [{
                data: {!! json_encode($categoryData ?? [5, 3, 2]) !!},
                backgroundColor: [
                    'rgba(59, 130, 246, 0.9)',
                    'rgba(34, 197, 94, 0.9)',
                    'rgba(249, 115, 22, 0.9)',
                    'rgba(168, 85, 247, 0.9)',
                    'rgba(236, 72, 153, 0.9)'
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