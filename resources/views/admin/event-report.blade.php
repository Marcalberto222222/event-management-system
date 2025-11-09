@extends('layouts.admin')

@section('title', 'Event Report')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.events') }}" class="text-blue-600 hover:underline">
        ← Back to All Events
    </a>
</div>

<!-- Event Info Card -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-2">Event Report</h2>
    <p class="text-lg text-gray-700">{{ $event->title }}</p>
    <p class="text-sm text-gray-600 mt-1">
        Organized by: {{ $event->organization->name }} • {{ $event->event_date->format('M d, Y • g:i A') }}
    </p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg shadow p-6 text-white">
        <div class="text-3xl font-bold mb-2">{{ $registered->count() }}</div>
        <div class="text-blue-100">Total Registered</div>
    </div>

    <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-lg shadow p-6 text-white">
        <div class="text-3xl font-bold mb-2">{{ $attended->count() }}</div>
        <div class="text-green-100">Attended</div>
    </div>

    <div class="bg-gradient-to-br from-red-400 to-red-600 rounded-lg shadow p-6 text-white">
        <div class="text-3xl font-bold mb-2">{{ $didNotAttend->count() }}</div>
        <div class="text-red-100">Did Not Attend</div>
    </div>
</div>

<!-- Tabs -->
<div class="bg-white rounded-lg shadow">
    <div class="border-b">
        <nav class="flex">
            <button onclick="showTab('registered')" id="tab-registered" 
                    class="tab-button px-6 py-3 font-medium border-b-2 border-blue-600 text-blue-600">
                Registered ({{ $registered->count() }})
            </button>
            <button onclick="showTab('attended')" id="tab-attended" 
                    class="tab-button px-6 py-3 font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                Attended ({{ $attended->count() }})
            </button>
            <button onclick="showTab('absent')" id="tab-absent" 
                    class="tab-button px-6 py-3 font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                Did Not Attend ({{ $didNotAttend->count() }})
            </button>
        </nav>
    </div>

    <div class="p-6">
        <!-- Tab 1: Registered -->
        <div id="content-registered" class="tab-content">
            @if($registered->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Name</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Student ID</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Registered Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($registered as $registration)
                                <tr>
                                    <td class="px-4 py-3 text-sm">{{ $registration->student->name }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $registration->student->email }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $registration->student->student_id ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $registration->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No registrations</p>
            @endif
        </div>

        <!-- Tab 2: Attended -->
        <div id="content-attended" class="tab-content hidden">
            @if($attended->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Name</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Check-in Time</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($attended as $attendance)
                                <tr>
                                    <td class="px-4 py-3 text-sm">{{ $attendance->student->name }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $attendance->student->email }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $attendance->checked_in_at->format('M d, Y • g:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No attendance records</p>
            @endif
        </div>

        <!-- Tab 3: Did Not Attend -->
        <div id="content-absent" class="tab-content hidden">
            @if($didNotAttend->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Name</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Student ID</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($didNotAttend as $registration)
                                <tr>
                                    <td class="px-4 py-3 text-sm">{{ $registration->student->name }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $registration->student->email }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $registration->student->student_id ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">All registered students attended!</p>
            @endif
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });

    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('border-blue-600', 'text-blue-600');
        button.classList.add('border-transparent', 'text-gray-500');
    });

    document.getElementById('content-' + tabName).classList.remove('hidden');

    const selectedButton = document.getElementById('tab-' + tabName);
    selectedButton.classList.add('border-blue-600', 'text-blue-600');
    selectedButton.classList.remove('border-transparent', 'text-gray-500');
}
</script>

@endsection