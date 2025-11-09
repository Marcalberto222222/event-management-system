@extends('layouts.public')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Back Button -->
    <a href="{{ route('home') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 mb-6">
        ← Back to Events
    </a>

    <!-- Event Card -->
    <div class="bg-white rounded-lg shadow-sm border p-8">
        
        <!-- Event Title -->
        <h1 class="text-3xl font-bold text-gray-900 mb-4">
            {{ $event->title }}
        </h1>

        <div class="border-b pb-6 mb-6">
            <!-- Event Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                <!-- Event Date & Time -->
                <div>
                    <p class="text-sm text-gray-500">Event Date & Time</p>
                    <p class="font-medium">📅 {{ $event->event_date->format('F d, Y') }}</p>
                    <p class="font-medium">🕐 {{ $event->event_date->format('g:i A') }}</p>
                    @if($event->event_end_time)
                        <p class="text-sm text-gray-600">Ends: {{ $event->event_end_time->format('g:i A') }}</p>
                    @endif
                </div>

                <!-- Location -->
                <div>
                    <p class="text-sm text-gray-500">Location</p>
                    <p class="font-medium">📍 {{ $event->location }}</p>
                </div>

                <!-- Organized By -->
                <div>
                    <p class="text-sm text-gray-500">Organized By</p>
                    <p class="font-medium">👤 {{ $event->organization->name }}</p>
                </div>

                <!-- Registration Period -->
                <div>
                    <p class="text-sm text-gray-500">Registration Period</p>
                    @if($event->registration_start || $event->registration_end)
                        <div class="mt-1">
                            @if($event->registration_start)
                                <p class="text-sm text-gray-700">Opens: {{ $event->registration_start->format('M d, Y g:i A') }}</p>
                            @endif
                            @if($event->registration_end)
                                <p class="text-sm text-gray-700">Closes: {{ $event->registration_end->format('M d, Y g:i A') }}</p>
                            @endif
                        </div>
                        
                        <!-- Registration Status Badge -->
                        <div class="mt-2">
                            @if($event->isRegistrationOpen())
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">
                                    ✓ Registration Open
                                </span>
                            @else
                                @if($event->registration_start && now()->lt($event->registration_start))
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold">
                                        ⏳ Opens Soon
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold">
                                        ✗ Registration Closed
                                    </span>
                                @endif
                            @endif
                        </div>
                    @else
                        <p class="font-medium text-green-600">✓ Always Open</p>
                    @endif
                </div>

                <!-- Capacity -->
                @if($event->max_capacity)
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500">Capacity</p>
                        @php
                            $registeredCount = $event->registrations()->where('status', 'registered')->count();
                            $remainingSlots = $event->max_capacity - $registeredCount;
                            $percentageFull = ($registeredCount / $event->max_capacity) * 100;
                        @endphp
                        <p class="font-medium">👥 {{ $registeredCount }} / {{ $event->max_capacity }} registered</p>
                        
                        @if($remainingSlots > 0)
                            <p class="text-sm mt-1">
                                <span class="text-green-600 font-medium">{{ $remainingSlots }} slots remaining</span>
                            </p>
                        @else
                            <p class="text-sm mt-1">
                                <span class="text-red-600 font-medium">⚠️ Event Full</span>
                            </p>
                        @endif
                        
                        <!-- Progress Bar -->
                        <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ min($percentageFull, 100) }}%"></div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Description -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-3">Description</h2>
            <p class="text-gray-700 whitespace-pre-line">{{ $event->description }}</p>
        </div>

        <!-- Registration Section -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
            @auth
                @if(auth()->user()->role === 'student')
                    @php
                        $isRegistered = $event->registrations()
                            ->where('student_id', auth()->id())
                            ->where('status', 'registered')
                            ->exists();
                        
                        $registeredCount = $event->registrations()->where('status', 'registered')->count();
                        $isFull = $event->max_capacity && $registeredCount >= $event->max_capacity;
                        $registrationOpen = $event->isRegistrationOpen();
                    @endphp

                    @if($isRegistered)
                        <p class="text-green-600 font-medium text-lg mb-2">✓ You are registered for this event</p>
                        <a href="{{ route('student.my-events') }}" class="text-blue-600 hover:underline">
                            View in My Registered Events
                        </a>
                    @elseif(!$registrationOpen)
                        <div class="mb-4">
                            @if($event->registration_start && now()->lt($event->registration_start))
                                <p class="text-yellow-600 font-medium text-lg mb-2">⏳ Registration Not Yet Open</p>
                                <p class="text-gray-600">Registration opens on {{ $event->registration_start->format('M d, Y \a\t g:i A') }}</p>
                            @else
                                <p class="text-red-600 font-medium text-lg mb-2">❌ Registration Closed</p>
                                <p class="text-gray-600">Registration ended on {{ $event->registration_end->format('M d, Y \a\t g:i A') }}</p>
                            @endif
                        </div>
                        <button disabled class="bg-gray-400 text-white px-6 py-3 rounded-lg font-medium cursor-not-allowed">
                            Registration Unavailable
                        </button>
                    @elseif($isFull)
                        <div class="mb-4">
                            <p class="text-red-600 font-medium text-lg mb-2">⚠️ Event Full</p>
                            <p class="text-gray-600">This event has reached maximum capacity.</p>
                        </div>
                        <button disabled class="bg-gray-400 text-white px-6 py-3 rounded-lg font-medium cursor-not-allowed">
                            Registration Closed
                        </button>
                    @else
                        <p class="text-gray-700 mb-4">Ready to join this event?</p>
                        
                        <!-- Show urgency messages -->
                        @if($event->registration_end && $event->registration_end->diffInDays(now()) <= 3)
                            <p class="text-sm text-red-600 mb-2 font-medium">
                                ⏰ Registration closes in {{ $event->registration_end->diffForHumans() }}!
                            </p>
                        @endif
                        
                        @if($event->max_capacity)
                            @php
                                $remainingSlots = $event->max_capacity - $registeredCount;
                            @endphp
                            @if($remainingSlots <= 10)
                                <p class="text-sm text-orange-600 mb-4">
                                    ⚡ Only {{ $remainingSlots }} {{ Str::plural('slot', $remainingSlots) }} left!
                                </p>
                            @endif
                        @endif
                        
                        <form method="POST" action="{{ route('student.register-event', $event->id) }}">
                            @csrf
                            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-medium shadow-lg hover:shadow-xl transition">
                                Register for this Event
                            </button>
                        </form>
                    @endif
                @else
                    <p class="text-gray-700">Only students can register for events.</p>
                @endif
            @else
                <p class="text-gray-700 mb-4">⚠️ Please login to register for this event</p>
                <div class="space-x-4">
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 inline-block">
                        Create Account
                    </a>
                </div>
            @endauth
        </div>

    </div>
</div>
@endsection