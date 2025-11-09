@extends('layouts.student')

@section('title', 'Post-Activity Feedback')

@section('content')

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-8">
        
        <!-- Event Info -->
        <div class="mb-6 pb-6 border-b">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $form->title }}</h1>
            <p class="text-gray-600">For: <strong>{{ $event->title }}</strong></p>
            @if($form->description)
                <p class="text-gray-600 mt-2">{{ $form->description }}</p>
            @endif
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('student.submit-post-activity-form', $event->id) }}">
            @csrf

            <div class="space-y-6">
                @foreach($form->questions as $index => $question)
                    <div class="border-b pb-6">
                        <label class="block text-sm font-medium text-gray-900 mb-3">
                            {{ $index + 1 }}. {{ $question['question'] }}
                            <span class="text-red-600">*</span>
                        </label>

                        @if($question['type'] === 'text')
                            <input type="text" 
                                   name="responses[{{ $index }}]" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500" 
                                   required>
                        
                        @elseif($question['type'] === 'textarea')
                            <textarea name="responses[{{ $index }}]" 
                                      rows="4" 
                                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500" 
                                      required></textarea>
                        
                        @elseif($question['type'] === 'rating')
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="flex items-center">
                                        <input type="radio" 
                                               name="responses[{{ $index }}]" 
                                               value="{{ $i }}" 
                                               class="mr-2" 
                                               required>
                                        <span>{{ $i }}</span>
                                    </label>
                                @endfor
                            </div>
                            <p class="text-xs text-gray-500 mt-1">1 = Poor, 5 = Excellent</p>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex gap-4">
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Submit Feedback
                </button>
                <a href="{{ route('student.certificates') }}" 
                   class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-medium">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</div>

@endsection