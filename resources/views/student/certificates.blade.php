@extends('layouts.student')

@section('title', 'My Certificates')

@section('content')

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-gray-900">My Certificates ({{ $certificates->count() }})</h2>
        <p class="text-sm text-gray-600 mt-1">Certificates for events you attended</p>
    </div>

    @if($certificates->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6">
            @foreach($certificates as $certificate)
                <div class="border rounded-lg p-6 hover:shadow-md transition">
                    <div class="text-center mb-4">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <span class="text-3xl">🎓</span>
                        </div>
                        <h3 class="font-semibold text-lg text-gray-900">{{ $certificate->event->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $certificate->event->organization->name }}</p>
                    </div>

                    <div class="text-center text-sm text-gray-600 mb-4">
                        <p>Event Date: {{ $certificate->event->event_date->format('M d, Y') }}</p>
                        @if($certificate->claimed_at)
                            <p class="text-green-600 mt-1">Claimed: {{ $certificate->claimed_at->format('M d, Y') }}</p>
                        @endif
                    </div>

                    <div class="text-center">
                        @php
                            $form = $certificate->event->postActivityForm;
                            $needsForm = $form && !$certificate->form_completed;
                        @endphp

                        @if($needsForm)
                            <!-- Must Complete Form First -->
                            <div class="mb-3">
                                <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold mb-2">
                                    ❌ Action Required
                                </span>
                            </div>
                            <a href="{{ route('student.post-activity-form', $certificate->event_id) }}" 
                               class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 w-full block mb-2 font-medium">
                                📝 Complete Feedback Form
                            </a>
                            <p class="text-xs text-gray-500">Required before claiming certificate</p>
                            
                        @elseif($certificate->claimed_at)
                            <!-- Already Claimed -->
                            <div class="mb-3">
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">
                                    ✓ Certificate Claimed
                                </span>
                            </div>
                            
                            @if($certificate->certificate_file)
                                <form method="POST" action="{{ route('student.claim-certificate', $certificate->id) }}">
                                    @csrf
                                    <button type="submit" 
                                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 w-full font-medium">
                                        📥 Download Certificate
                                    </button>
                                </form>
                            @else
                                <button class="px-4 py-2 bg-gray-400 text-white rounded-lg w-full cursor-not-allowed" disabled>
                                    Certificate Processing...
                                </button>
                            @endif
                            
                        @else
                            <!-- Ready to Claim -->
                            <div class="mb-3">
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold">
                                    ✓ Ready to Claim
                                </span>
                            </div>
                            <form method="POST" action="{{ route('student.claim-certificate', $certificate->id) }}">
                                @csrf
                                <button type="submit" 
                                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 w-full font-medium">
                                    🎓 Claim Certificate
                                </button>
                            </form>
                            @if(!$form)
                                <p class="text-xs text-gray-500 mt-2">No feedback form for this event</p>
                            @endif
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-12 text-center">
            <div class="text-6xl mb-4">🎓</div>
            <p class="text-gray-500 text-lg font-medium">You don't have any certificates yet</p>
            <p class="text-gray-400 mt-2">Attend events to earn certificates!</p>
            <a href="{{ route('home') }}" class="inline-block mt-6 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Browse Events
            </a>
        </div>
    @endif
</div>

@endsection