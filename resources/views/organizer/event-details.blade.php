@extends('layouts.organizer')

@section('title', 'Event Details')

@section('content')

<div class="mb-6">
    <a href="{{ route('organizer.my-events') }}" class="text-blue-600 hover:underline">
        ← Back to My Events
    </a>
</div>

<!-- Event Header -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="flex justify-between items-start mb-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $event->title }}</h2>
            <p class="text-gray-600 mt-1">{{ $event->organization->name }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('organizer.edit-event', $event->id) }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Edit Event
            </a>
            <form method="POST" action="{{ route('organizer.delete-event', $event->id) }}" 
                  onsubmit="return confirm('Are you sure?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <!-- Event Details -->
    <div class="grid grid-cols-2 gap-4 text-sm">
        <div>
            <span class="text-gray-600">Date:</span>
            <span class="font-medium">{{ $event->event_date->format('M d, Y g:i A') }}</span>
        </div>
        <div>
            <span class="text-gray-600">Location:</span>
            <span class="font-medium">{{ $event->location }}</span>
        </div>
        <div>
            <span class="text-gray-600">Category:</span>
            <span class="font-medium">{{ $event->category }}</span>
        </div>
        <div>
            <span class="text-gray-600">Status:</span>
            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">{{ ucfirst($event->status) }}</span>
        </div>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="bg-white rounded-lg shadow mb-6">
    <div class="border-b">
        <nav class="flex">
            <button onclick="showTab('registrations')" 
                    class="tab-button px-6 py-4 font-medium border-b-2 border-blue-600 text-blue-600">
                Registrations ({{ $event->registrations->count() }})
            </button>
            <button onclick="showTab('attendance')" 
                    class="tab-button px-6 py-4 font-medium border-b-2 border-transparent text-gray-600 hover:text-blue-600">
                Attendance ({{ $event->attendances->count() }})
            </button>
            <button onclick="showTab('form')" 
                    class="tab-button px-6 py-4 font-medium border-b-2 border-transparent text-gray-600 hover:text-blue-600">
                Post-Activity Form
            </button>
        </nav>
    </div>

    <!-- Tab Content -->
    <div class="p-6">
        
        <!-- Registrations Tab -->
        <div id="registrations-tab" class="tab-content">
            <h3 class="text-lg font-semibold mb-4">Registered Students</h3>
            
            @if($event->registrations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($event->registrations as $registration)
                                <tr>
                                    <td class="px-4 py-3 text-sm">{{ $registration->student->name }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $registration->student->email }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $registration->student->student_id ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $registration->created_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @php
                                            $attended = $event->attendances->where('student_id', $registration->student_id)->first();
                                        @endphp
                                        
                                        @if($attended)
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">✓ Checked In</span>
                                        @else
                                            <form method="POST" action="{{ route('organizer.check-in', $event->id) }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="student_id" value="{{ $registration->student_id }}">
                                                <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">
                                                    Check In
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500">No registrations yet.</p>
            @endif
        </div>

        <!-- Attendance Tab -->
        <div id="attendance-tab" class="tab-content hidden">
            <h3 class="text-lg font-semibold mb-4">Students Who Attended</h3>
            
            @if($event->attendances->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Checked In</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($event->attendances as $attendance)
                                <tr>
                                    <td class="px-4 py-3 text-sm">{{ $attendance->student->name }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $attendance->student->email }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $attendance->student->student_id ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm">{{ $attendance->checked_in_at->format('M d, Y g:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500">No attendance records yet.</p>
            @endif
        </div>

        <!-- Post-Activity Form Tab -->
        <div id="form-tab" class="tab-content hidden">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Post-Activity Feedback Form</h3>
                
                @if($event->postActivityForm)
                    <a href="{{ route('organizer.create-post-activity-form', $event->id) }}" 
                       class="px-4 py-2 bg-orange-600 text-white rounded hover:bg-orange-700">
                        Edit Form
                    </a>
                @else
                    <a href="{{ route('organizer.create-post-activity-form', $event->id) }}" 
                       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        + Create Form
                    </a>
                @endif
            </div>

            @if($event->postActivityForm)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <p class="text-sm text-blue-800">
                        ✓ Post-activity form is active. Students must complete this before claiming certificates.
                    </p>
                </div>

                <div class="bg-white border rounded-lg p-4">
                    <h4 class="font-semibold mb-3">Form Questions:</h4>
                    <ol class="space-y-3">
                        @foreach($event->postActivityForm->questions as $index => $question)
                            <li class="border-l-4 border-blue-500 pl-4 py-2">
                                <div class="font-medium text-gray-900">{{ $index + 1 }}. {{ $question['question'] }}</div>
                                <div class="text-sm text-gray-600 mt-1">
                                    Type: 
                                    @if($question['type'] === 'text')
                                        Short Text
                                    @elseif($question['type'] === 'textarea')
                                        Long Text
                                    @elseif($question['type'] === 'rating')
                                        Rating (1-5 stars)
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="mt-4">
                    <form method="POST" action="{{ route('organizer.create-post-activity-form', $event->id) }}" 
                          onsubmit="return confirm('This will delete the current form and all responses. Continue?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Delete Form
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                    <div class="text-5xl mb-4">📝</div>
                    <p class="text-gray-600 mb-4">No post-activity form created yet</p>
                    <p class="text-sm text-gray-500 mb-6">
                        Create a feedback form to collect student responses after the event.<br>
                        Students must complete this form before claiming their certificates.
                    </p>
                    <a href="{{ route('organizer.create-post-activity-form', $event->id) }}" 
                       class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        + Create Post-Activity Form
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>

<!-- Tab Switching Script -->
<script>
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Remove active state from all buttons
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('border-blue-600', 'text-blue-600');
        btn.classList.add('border-transparent', 'text-gray-600');
    });
    
    // Show selected tab
    document.getElementById(tabName + '-tab').classList.remove('hidden');
    
    // Highlight active button
    event.target.classList.remove('border-transparent', 'text-gray-600');
    event.target.classList.add('border-blue-600', 'text-blue-600');
}
</script>

@endsection
