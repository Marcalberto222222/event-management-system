@extends('layouts.public')

@section('content')

<!-- Hero Section - Softer Colors -->
<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-4 text-gray-900">
                Discover Events
            </h1>
            <p class="text-xl md:text-2xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Join workshops, seminars, and conferences that inspire growth
            </p>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto mb-8">
                <form method="GET" action="{{ route('home') }}" class="relative">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Search for events..." 
                        class="w-full px-6 py-4 rounded-xl text-gray-900 border-2 border-gray-200 focus:border-blue-500 focus:outline-none shadow-sm"
                    >
                    <button 
                        type="submit" 
                        class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-blue-600 text-white px-6 py-2.5 rounded-lg hover:bg-blue-700 transition font-medium"
                    >
                        Search
                    </button>
                </form>
            </div>

            <!-- Stats - Minimal Design -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6 max-w-3xl mx-auto">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-4xl font-bold text-blue-600">{{ $totalEvents }}</div>
                    <div class="text-gray-600 text-sm mt-1">Active Events</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-4xl font-bold text-blue-600">{{ $totalOrganizations }}</div>
                    <div class="text-gray-600 text-sm mt-1">Organizations</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 col-span-2 md:col-span-1">
                    <div class="text-4xl font-bold text-blue-600">100+</div>
                    <div class="text-gray-600 text-sm mt-1">Happy Students</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white border-b sticky top-0 z-10 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-wrap gap-3 items-center justify-between">
            
            <!-- Category Filters -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition border {{ !request('category') ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:border-blue-400' }}">
                    All Events
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('home', ['category' => $category]) }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium transition border {{ request('category') == $category ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:border-blue-400' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </div>

            <!-- Sort Dropdown -->
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600 font-medium">Sort:</label>
                <select 
                    onchange="window.location.href='{{ route('home') }}?sort=' + this.value + '{{ request('category') ? '&category=' . request('category') : '' }}{{ request('search') ? '&search=' . request('search') : '' }}'"
                    class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
                    <option value="date" {{ request('sort') == 'date' || !request('sort') ? 'selected' : '' }}>Date</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Popular</option>
                    <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>New</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Events Grid -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 bg-gray-50">
    
    <!-- Results Info -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">
            @if(request('search'))
                Results for "{{ request('search') }}"
            @elseif(request('category'))
                {{ request('category') }} Events
            @else
                Upcoming Events
            @endif
        </h2>
        <p class="text-gray-600 mt-1">{{ $events->total() }} events available</p>
    </div>

    @if($events->count() > 0)
        <!-- Event Cards Grid - Clean Minimal Design -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @foreach($events as $event)
                <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-200 group">
                    
                    <!-- Simple Header Bar -->
                    <div class="h-2 bg-gradient-to-r from-blue-500 to-indigo-500"></div>

                    <!-- Event Content -->
                    <div class="p-6">
                        <!-- Top Meta Info -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-semibold">
                                {{ $event->category }}
                            </span>
                            @if($event->isRegistrationOpen())
                                <span class="inline-block px-3 py-1 bg-green-50 text-green-700 rounded-lg text-xs font-semibold">
                                    ✓ Open
                                </span>
                            @else
                                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold">
                                    Closed
                                </span>
                            @endif
                        </div>

                        <!-- Event Title -->
                        <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition">
                            {{ $event->title }}
                        </h3>

                        <!-- Description -->
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                            {{ Str::limit($event->description, 100) }}
                        </p>

                        <!-- Event Meta Info -->
                        <div class="space-y-2 mb-5 text-sm text-gray-600">
                            <!-- Date -->
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span class="font-medium text-gray-900">{{ $event->event_date->format('M d, Y') }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $event->event_date->format('g:i A') }}</span>
                            </div>

                            <!-- Location -->
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                </svg>
                                {{ Str::limit($event->location, 30) }}
                            </div>

                            <!-- Organization -->
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                {{ Str::limit($event->organization->name, 30) }}
                            </div>
                        </div>

                        <!-- Capacity Bar -->
                        @if($event->max_capacity)
                            @php
                                $percentage = ($event->registrations_count / $event->max_capacity) * 100;
                            @endphp
                            <div class="mb-5">
                                <div class="flex justify-between text-xs text-gray-600 mb-1.5">
                                    <span>{{ $event->registrations_count }} registered</span>
                                    <span>{{ $event->max_capacity }} capacity</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    <div class="bg-blue-600 h-1.5 rounded-full transition-all" style="width: {{ min($percentage, 100) }}%"></div>
                                </div>
                            </div>
                        @endif

                        <!-- View Button -->
                        <a href="{{ route('event.details', $event->id) }}" 
                           class="block w-full text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all shadow-sm hover:shadow-md">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $events->links() }}
        </div>

    @else
        <!-- Empty State -->
        <div class="text-center py-20 bg-white rounded-xl shadow-sm">
            <div class="text-6xl mb-4">🔍</div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">No Events Found</h3>
            <p class="text-gray-600 mb-6">
                @if(request('search'))
                    Try adjusting your search or filters
                @else
                    Check back later for upcoming events
                @endif
            </p>
            <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Clear Filters
            </a>
        </div>
    @endif
</div>

<!-- Call to Action Section - Softer -->
@guest
<div class="bg-gradient-to-br from-slate-800 to-slate-900 text-white py-16">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h2 class="text-4xl font-bold mb-4">Ready to Get Started?</h2>
        <p class="text-xl text-gray-300 mb-8">Join our community and discover amazing learning opportunities</p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-gray-900 rounded-xl font-bold hover:bg-gray-100 transition shadow-lg">
                Create Account
            </a>
            <a href="{{ route('login') }}" class="px-8 py-4 bg-transparent border-2 border-white text-white rounded-xl font-bold hover:bg-white hover:text-gray-900 transition">
                Sign In
            </a>
        </div>
    </div>
</div>
@endguest

<!-- Simplified Styles -->
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

@endsection