@extends('layouts.admin')

@section('title', 'Event Cancellation Requests')

@section('content')

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-gray-900">Pending Cancellation Requests ({{ $requests->count() }})</h2>
    </div>

    @if($requests->count() > 0)
        <div class="divide-y">
            @foreach($requests as $request)
                <div class="p-6 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $request->event->title }}</h3>
                            <p class="text-sm text-gray-600 mt-1">
                                By: {{ $request->organizer->name }} ({{ $request->event->organization->name }})
                            </p>
                            <p class="text-sm text-gray-600 mt-1">
                                📅 Event Date: {{ $request->event->event_date->format('M d, Y • g:i A') }}
                            </p>
                            <p class="text-sm text-gray-600 mt-1">
                                👥 {{ $request->event->registrations()->where('status', 'registered')->count() }} students registered
                            </p>
                            
                            <div class="mt-4 p-4 bg-gray-50 rounded">
                                <p class="text-sm font-medium text-gray-700 mb-2">Reason for Cancellation:</p>
                                <p class="text-sm text-gray-600">{{ $request->reason }}</p>
                            </div>

                            <p class="text-xs text-gray-500 mt-2">
                                Requested: {{ $request->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <!-- Icon Buttons -->
                        <div class="flex gap-2 ml-4">
                            <!-- Approve Button -->
                            <form method="POST" action="{{ route('admin.approve-cancellation', $request->id) }}">
                                @csrf
                                <button type="submit" 
                                        onclick="return confirm('Approve this cancellation? The event will be marked as cancelled.')"
                                        class="p-2 bg-green-600 text-white rounded hover:bg-green-700"
                                        title="Approve Cancellation">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                            </form>

                            <!-- Reject Button -->
                            <form method="POST" action="{{ route('admin.reject-cancellation', $request->id) }}">
                                @csrf
                                <button type="submit" 
                                        onclick="return confirm('Reject this cancellation request?')"
                                        class="p-2 bg-red-600 text-white rounded hover:bg-red-700"
                                        title="Reject Request">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </form>

                            <!-- View Event Button -->
                            <a href="{{ route('admin.event-details', $request->event_id) }}" 
                               class="p-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                               title="View Event Details">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-12 text-center">
            <p class="text-gray-500 text-lg">No pending cancellation requests</p>
        </div>
    @endif
</div>

@endsection