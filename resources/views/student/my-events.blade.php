@extends('layouts.student')

@section('title', 'My Registered Events')

@section('content')

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-gray-900">My Registered Events ({{ $registrations->count() }})</h2>
    </div>

    @if($registrations->count() > 0)
        <div class="divide-y">
            @foreach($registrations as $registration)
                <div class="p-6 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $registration->event->title }}</h3>
                            <p class="text-sm text-gray-600 mt-1">By: {{ $registration->event->organization->name }}</p>
                            
                            <div class="flex flex-wrap gap-4 mt-3 text-sm text-gray-600">
                                <span>📅 {{ $registration->event->event_date->format('M d, Y • g:i A') }}</span>
                                <span>📍 {{ $registration->event->location }}</span>
                            </div>

                            <div class="mt-3">
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-xs font-medium">
                                    ✅ Registered
                                </span>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('event.details', $registration->event->id) }}" 
                               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                View Details
                            </a>
                            <form method="POST" action="{{ route('student.cancel-registration', $registration->id) }}" 
                                  onsubmit="return confirm('Are you sure you want to cancel this registration?')">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                                    Cancel
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-12 text-center">
            <p class="text-gray-500 text-lg">You haven't registered for any events yet.</p>
            <a href="{{ route('home') }}" class="inline-block mt-4 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Browse Events
            </a>
        </div>
    @endif
</div>

@endsection