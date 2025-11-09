@extends('layouts.organizer')

@section('title', 'Edit Event')

@section('content')

<div class="max-w-3xl">
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('organizer.update-event', $event->id) }}">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Event Title *</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500" 
                       required>
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                <textarea name="description" rows="5" 
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500" 
                          required>{{ old('description', $event->description) }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                <input type="text" name="category" value="{{ old('category', $event->category) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                @error('category')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

           <!-- Event Date & Time Section -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <!-- Event Start Date & Time -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Event Start Date & Time *
        </label>
        <input type="datetime-local" 
               name="event_date" 
               value="{{ old('event_date', $event->event_date?->format('Y-m-d\TH:i')) }}"
               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500" 
               required>
        @error('event_date')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Event End Time -->
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Event End Date & Time *
        </label>
        <input type="datetime-local" 
               name="event_end_time" 
               value="{{ old('event_end_time', $event->event_end_time?->format('Y-m-d\TH:i')) }}"
               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500" 
               required>
        @error('event_end_time')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Registration Period Section -->
<div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
    <h3 class="text-sm font-semibold text-blue-900 mb-3">📅 Registration Period (Optional)</h3>
    <p class="text-xs text-blue-700 mb-4">Set when students can register. Leave blank for always open.</p>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Registration Start -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Registration Opens
            </label>
            <input type="datetime-local" 
                   name="registration_start" 
                   value="{{ old('registration_start', $event->registration_start?->format('Y-m-d\TH:i')) }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            @error('registration_start')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Registration End -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Registration Closes
            </label>
            <input type="datetime-local" 
                   name="registration_end" 
                   value="{{ old('registration_end', $event->registration_end?->format('Y-m-d\TH:i')) }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            @error('registration_end')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

            <!-- Location -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                <input type="text" name="location" value="{{ old('location', $event->location) }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500" 
                       required>
                @error('location')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Max Capacity -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Max Capacity</label>
                <input type="number" name="max_capacity" value="{{ old('max_capacity', $event->max_capacity) }}" 
                       min="1" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                @error('max_capacity')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                <select name="status" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500" 
                        required>
                    <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $event->status) === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="cancelled" {{ old('status', $event->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="completed" {{ old('status', $event->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
                @error('status')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Update Event
                </button>
                <a href="{{ route('organizer.event-details', $event->id) }}" 
                   class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection