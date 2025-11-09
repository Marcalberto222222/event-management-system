@extends('layouts.admin')

@section('title', $event->title)

@section('content')

<!-- Event Info Card -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="flex justify-between items-start mb-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $event->title }}</h2>
            <p class="text-gray-600 mt-1">Organized by: {{ $event->organization->name }}</p>
        </div>
        <form method="POST" action="{{ route('admin.delete-event', $event->id) }}" 
              onsubmit="return confirm('Are you sure you want to delete this event?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Delete Event
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
        <div>
            <p class="text-gray-500">Date & Time</p>
            <p class="font-medium">📅 {{ $event->event_date->format('M d, Y • g:i A') }}</p>
        </div>
        <div>
            <p class="text-gray-500">Location</p>
            <p class="font-medium">📍 {{ $event->location }}</p>
        </div>
        <div>
            <p class="text-gray-500">Registrations</p>
            <p class="font-medium">👥 {{ $event->registrations->count() }} students</p>
        </div>
        <div>
            <p class="text-gray-500">Status</p>
            <p class="font-medium">
                @if($event->status === 'published')
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Published</span>
                @elseif($event->status === 'draft')
                    <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded text-xs">Draft</span>
                @elseif($event->status === 'cancelled')
                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Cancelled</span>
                @else
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">Completed</span>
                @endif
            </p>
        </div>
    </div>

    <div class="mt-4 pt-4 border-t">
        <h3 class="font-semibold mb-2">Description</h3>
        <p class="text-gray-700">{{ $event->description }}</p>
    </div>
</div>

<!-- Registered Students -->
<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-gray-900">Registered Students ({{ $event->registrations->count() }})</h2>
    </div>

    @if($event->registrations->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Attendance</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($event->registrations as $registration)
                        @php
                            $attended = $event->attendances->where('student_id', $registration->student_id)->first();
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $registration->student->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $registration->student->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $registration->student->student_id ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $registration->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if($attended)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                                        ✓ Attended ({{ $attended->checked_in_at->format('M d, Y') }})
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded text-xs">Not Yet</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-12 text-center">
            <p class="text-gray-500">No registrations yet.</p>
        </div>
    @endif
</div>

@endsection