@extends('layouts.admin')

@section('title', 'Reports')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">System Reports</h2>
    <p class="text-gray-600 mt-1">View attendance and registration reports across all organizations</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" action="{{ route('admin.reports') }}" class="flex flex-wrap gap-4">
        
        <select name="organization_id" class="border border-gray-300 rounded px-3 py-2">
            <option value="">All Organizations</option>
            @foreach($organizations as $org)
                <option value="{{ $org->id }}" {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                    {{ $org->name }}
                </option>
            @endforeach
        </select>

        <select name="status" class="border border-gray-300 rounded px-3 py-2">
            <option value="">All Status</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <input type="date" name="date_from" value="{{ request('date_from') }}" 
               class="border border-gray-300 rounded px-3 py-2">
        
        <input type="date" name="date_to" value="{{ request('date_to') }}" 
               class="border border-gray-300 rounded px-3 py-2">

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Apply Filters
        </button>
        <a href="{{ route('admin.reports') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
            Clear
        </a>
    </form>
</div>

<!-- Events Table -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold text-gray-900">Event Reports ({{ $events->count() }})</h3>
    </div>

    @if($events->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Event</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Organization</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Attended</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Didn't Attend</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($events as $event)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $event->title }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $event->organization->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $event->event_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $event->registrations_count }}</td>
                            <td class="px-6 py-4 text-sm text-green-600 font-medium">{{ $event->attendances_count }}</td>
                            <td class="px-6 py-4 text-sm text-red-600 font-medium">
                                {{ $event->registrations_count - $event->attendances_count }}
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
    <a href="{{ route('admin.event-report', $event->id) }}" 
       class="text-blue-600 hover:text-blue-800" title="View Report">
        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
    </a>
</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-12 text-center">
            <p class="text-gray-500">No events found</p>
        </div>
    @endif
</div>

@endsection