@extends('layouts.student')

@section('title', 'My Attendance History')

@section('content')

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-gray-900">My Attendance History ({{ $attendances->count() }} events attended)</h2>
        <p class="text-sm text-gray-600 mt-1">Events you have attended</p>
    </div>

    @if($attendances->count() > 0)
        <div class="divide-y">
            @foreach($attendances as $attendance)
                @php
                    $event = $attendance->event;
                    $hasForm = $event->postActivityForm !== null;
                    
                    $certificate = App\Models\Certificate::where('event_id', $event->id)
                        ->where('student_id', Auth::id())
                        ->first();
                    
                    $formCompleted = $certificate ? $certificate->form_completed : false;
                    $certificateClaimed = $certificate && $certificate->claimed_at;
                @endphp

                <div class="p-6 hover:bg-gray-50">
                    <div class="flex items-start justify-between gap-4">
                        <!-- Event Info -->
                        <div class="flex-1">
                            <div class="flex items-start">
                                <div class="text-green-600 text-2xl mr-3">✓</div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $event->title }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">By: {{ $event->organization->name }}</p>
                                    <p class="text-sm text-gray-500 mt-2">
                                        📅 Attended: {{ $attendance->checked_in_at->format('M d, Y • g:i A') }}
                                    </p>

                                    <!-- Status -->
                                    <div class="mt-3">
                                        @if($hasForm && !$formCompleted)
                                            <span class="inline-block px-3 py-1 bg-orange-100 text-orange-800 rounded text-xs font-bold">
                                                ⚠️ Form Required
                                            </span>
                                        @elseif($certificateClaimed)
                                            <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">
                                                ✓ Certificate Claimed
                                            </span>
                                        @elseif($certificate)
                                            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded text-xs font-bold">
                                                ✓ Ready to Claim
                                            </span>
                                        @else
                                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">
                                                Certificate Pending
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col gap-2 min-w-[160px]">
                            
                            @if($hasForm && !$formCompleted)
                                <a href="{{ route('student.post-activity-form', $event->id) }}" 
                                   class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 text-sm font-medium text-center">
                                    📝 Complete Form
                                </a>
                            @endif

                            @if($certificate && $formCompleted && !$certificateClaimed)
                                <form method="POST" action="{{ route('student.claim-certificate', $certificate->id) }}">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">
                                        🎓 Claim Certificate
                                    </button>
                                </form>
                            @endif

                            @if($certificateClaimed)
                                <form method="POST" action="{{ route('student.claim-certificate', $certificate->id) }}">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium">
                                        📥 Download
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('event.details', $event->id) }}" 
                               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-sm font-medium text-center">
                                View Event
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-12 text-center">
            <div class="text-6xl mb-4">📅</div>
            <p class="text-gray-500 text-lg font-medium">No attendance records yet</p>
            <p class="text-gray-400 mt-2">Attend events to see your history here</p>
            <a href="{{ route('home') }}" class="inline-block mt-6 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Browse Events
            </a>
        </div>
    @endif
</div>

@endsection