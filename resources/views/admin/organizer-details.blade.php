@extends('layouts.admin')

@section('title', 'Organizer Details')

@section('content')

<!-- Organizer Info Card -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="flex justify-between items-start mb-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $organizer->organization->name ?? 'N/A' }}</h2>
            <p class="text-gray-600 mt-1">{{ $organizer->name }} • {{ $organizer->email }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.edit-user', $organizer->id) }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Edit User
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <div>
            <p class="text-gray-500">Status</p>
            <p class="font-medium">
                @if($organizer->status === 'active')
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Active</span>
                @else
                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Suspended</span>
                @endif
            </p>
        </div>
        <div>
            <p class="text-gray-500">Total Events</p>
            <p class="font-medium">{{ $organizer->events->count() }} events</p>
        </div>
        <div>
            <p class="text-gray-500">Joined Date</p>
            <p class="font-medium">{{ $organizer->created_at->format('M d, Y') }}</p>
        </div>
    </div>

    @if($organizer->organization)
        <div class="mt-4 pt-4 border-t">
            <h3 class="font-semibold mb-2">Organization Details</h3>
            <p class="text-gray-700">{{ $organizer->organization->description }}</p>
            @if($organizer->organization->contact_email)
                <p class="text-sm text-gray-600 mt-2">📧 {{ $organizer->organization->contact_email }}</p>
            @endif
            @if($organizer->organization->contact_phone)
                <p class="text-sm text-gray-600">📱 {{ $organizer->organization->contact_phone }}</p>
            @endif
        </div>
    @endif
</div>

<!-- Events Created by This Organizer -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-gray-900">Events ({{ $organizer->events->count() }})</h2>
    </div>

    @if($organizer->events->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Event Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($organizer->events as $event)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $event->title }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $event->event_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $event->location }}</td>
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
                                <a href="{{ route('admin.event-details', $event->id) }}" class="text-blue-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-12 text-center">
            <p class="text-gray-500">No events created yet.</p>
        </div>
    @endif
</div>

@endsection