@extends('layouts.admin')

@section('title', 'Audit Trail')

@section('content')

<!-- Filters -->
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" action="{{ route('admin.audit-trail') }}" class="flex flex-wrap gap-4">
        
        <select name="user_id" class="border border-gray-300 rounded px-3 py-2">
            <option value="">All Users</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} ({{ ucfirst($user->role) }})
                </option>
            @endforeach
        </select>

        <select name="action" class="border border-gray-300 rounded px-3 py-2">
            <option value="">All Actions</option>
            <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>Created</option>
            <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>Updated</option>
            <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>Deleted</option>
            <option value="approved_cancellation" {{ request('action') == 'approved_cancellation' ? 'selected' : '' }}>Approved Cancellation</option>
        </select>

        <select name="model_type" class="border border-gray-300 rounded px-3 py-2">
            <option value="">All Types</option>
            <option value="Event" {{ request('model_type') == 'Event' ? 'selected' : '' }}>Event</option>
            <option value="User" {{ request('model_type') == 'User' ? 'selected' : '' }}>User</option>
            <option value="Organization" {{ request('model_type') == 'Organization' ? 'selected' : '' }}>Organization</option>
        </select>

        <input type="date" name="date_from" value="{{ request('date_from') }}" 
               class="border border-gray-300 rounded px-3 py-2">
        
        <input type="date" name="date_to" value="{{ request('date_to') }}" 
               class="border border-gray-300 rounded px-3 py-2">

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Apply Filters
        </button>
        <a href="{{ route('admin.audit-trail') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
            Clear
        </a>
    </form>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-gray-900">Audit Trail</h2>
        <p class="text-sm text-gray-600 mt-1">Track all changes made by organizers and admins</p>
    </div>

    @if($logs->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Model</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Changes</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $log->created_at->format('M d, Y') }}<br>
                                <span class="text-xs">{{ $log->created_at->format('g:i A') }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-medium text-gray-900">{{ $log->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ ucfirst($log->user->role) }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 rounded text-xs
                                    @if($log->action === 'created') bg-green-100 text-green-800
                                    @elseif($log->action === 'updated') bg-blue-100 text-blue-800
                                    @elseif($log->action === 'deleted') bg-red-100 text-red-800
                                    @else bg-purple-100 text-purple-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $log->model_type }} #{{ $log->model_id }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($log->old_values || $log->new_values)
                                    <button onclick="toggleDetails('log-{{ $log->id }}')" 
                                            class="text-blue-600 hover:underline text-xs">
                                        View Details
                                    </button>
                                    <div id="log-{{ $log->id }}" class="hidden mt-2 p-2 bg-gray-50 rounded text-xs">
                                        @if($log->old_values)
                                            <div class="mb-2">
                                                <strong>Before:</strong>
                                                <pre class="mt-1">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                        @endif
                                        @if($log->new_values)
                                            <div>
                                                <strong>After:</strong>
                                                <pre class="mt-1">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $log->ip_address }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-6 border-t">
            {{ $logs->links() }}
        </div>
    @else
        <div class="p-12 text-center">
            <p class="text-gray-500 text-lg">No audit logs found</p>
        </div>
    @endif
</div>

<script>
function toggleDetails(id) {
    const element = document.getElementById(id);
    element.classList.toggle('hidden');
}
</script>

@endsection