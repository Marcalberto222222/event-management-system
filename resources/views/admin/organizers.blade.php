@extends('layouts.admin')

@section('title', 'Organizer Management')

@section('content')

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-gray-900">All Organizers ({{ $organizers->count() }})</h2>
    </div>

    @if($organizers->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Organization Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact Person</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Events Count</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($organizers as $organizer)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $organizer->organization->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $organizer->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $organizer->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $organizer->events_count }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if($organizer->status === 'active')
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Active</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Suspended</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('admin.organizer-details', $organizer->id) }}" class="text-blue-600 hover:underline">View Details</a>
                                <span class="text-gray-300">|</span>
                                <a href="{{ route('admin.edit-user', $organizer->id) }}" class="text-blue-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-12 text-center">
            <p class="text-gray-500 text-lg">No organizers found.</p>
        </div>
    @endif
</div>

@endsection