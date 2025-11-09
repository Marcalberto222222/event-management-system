@extends('layouts.organizer')

@section('title', 'Reports')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Event Reports</h2>
    <p class="text-gray-600 mt-1">View detailed analytics for all your events</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" action="{{ route('organizer.reports') }}" class="flex flex-wrap gap-4">
        
        <select name="status" class="border border-gray-300 rounded px-3 py-2">
            <option value="">All Status</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>

        <input type="date" name="date_from" value="{{ request('date_from') }}" 
               placeholder="From Date" class="border border-gray-300 rounded px-3 py-2">
        
        <input type="date" name="date_to" value="{{ request('date_to') }}" 
               placeholder="To Date" class="border border-gray-300 rounded px-3 py-2">

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Apply Filters
        </button>
        <a href="{{ route('organizer.reports') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
            Clear
        </a>
    </form>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white">
        <div class="text-3xl font-bold mb-2">{{ $events->count() }}</div>
        <div class="text-blue-100 text-sm">Total Events</div>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow p-6 text-white">
        <div class="text-3xl font-bold mb-2">{{ $events->sum('registrations_count') }}</div>
        <div class="text-green-100 text-sm">Total Registrations</div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white">
        <div class="text-3xl font-bold mb-2">{{ $events->sum('attendances_count') }}</div>
        <div class="text-purple-100 text-sm">Total Attendance</div>
    </div>

    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg shadow p-6 text-white">
        @php
            $totalRegistrations = $events->sum('registrations_count');
            $totalAttendances = $events->sum('attendances_count');
            $attendanceRate = $totalRegistrations > 0 ? round(($totalAttendances / $totalRegistrations) * 100) : 0;
        @endphp
        <div class="text-3xl font-bold mb-2">{{ $attendanceRate }}%</div>
        <div class="text-orange-100 text-sm">Attendance Rate</div>
    </div>
</div>

<!-- Events Table -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold text-gray-900">All Events ({{ $events->count() }})</h3>
    </div>

    @if($events->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Event Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Attended</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($events as $event)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $event->title }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $event->event_date->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $event->registrations_count }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $event->attendances_count }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @php
                                    $rate = $event->registrations_count > 0 
                                        ? round(($event->attendances_count / $event->registrations_count) * 100) 
                                        : 0;
                                @endphp
                                <span class="px-2 py-1 rounded text-xs font-medium
                                    @if($rate >= 80) bg-green-100 text-green-800
                                    @elseif($rate >= 50) bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ $rate }}%
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($event->status === 'published')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Published</span>
                                @elseif($event->status === 'draft')
                                    <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded text-xs">Draft</span>
                                @elseif($event->status === 'cancelled')
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Cancelled</span>
                                @else
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">Completed</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('organizer.event-report', $event->id) }}" 
                                   class="text-blue-600 hover:underline">
                                    View Report
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-12 text-center">
            <p class="text-gray-500 text-lg">No events found</p>
        </div>
    @endif
</div>

@endsection