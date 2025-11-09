@extends('layouts.organizer')

@section('title', 'Request Event Cancellation')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('organizer.my-events') }}" class="text-blue-600 hover:underline">
            ← Back to My Events
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Request Event Cancellation</h2>
        <p class="text-gray-600 mb-6">For: <strong>{{ $event->title }}</strong></p>

        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded">
            <p class="text-sm text-yellow-800">
                ⚠️ <strong>Note:</strong> Cancellation requests must be approved by a Super Admin before the event status is changed.
            </p>
        </div>

        <form method="POST" action="{{ route('organizer.store-cancellation', $event->id) }}">
            @csrf

            <!-- Reason -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Reason for Cancellation *
                </label>
                <textarea name="reason" 
                          rows="6" 
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500" 
                          placeholder="Please provide a detailed reason for cancelling this event..."
                          required>{{ old('reason') }}</textarea>
                @error('reason')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Minimum 10 characters</p>
            </div>

            <!-- Event Details -->
            <div class="mb-6 p-4 bg-gray-50 rounded">
                <h3 class="font-semibold mb-2">Event Details</h3>
                <div class="space-y-1 text-sm text-gray-600">
                    <p><strong>Date:</strong> {{ $event->event_date->format('M d, Y • g:i A') }}</p>
                    <p><strong>Location:</strong> {{ $event->location }}</p>
                    <p><strong>Registrations:</strong> {{ $event->registrations()->where('status', 'registered')->count() }} students</p>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit" 
                        class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium">
                    Submit Cancellation Request
                </button>
                <a href="{{ route('organizer.my-events') }}" 
                   class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection