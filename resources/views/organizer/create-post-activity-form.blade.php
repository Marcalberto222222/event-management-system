@extends('layouts.organizer')

@section('title', $event->postActivityForm ? 'Edit Post-Activity Form' : 'Create Post-Activity Form')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('organizer.event-details', $event->id) }}" class="text-blue-600 hover:underline">
            ← Back to Event
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">
            {{ $event->postActivityForm ? 'Edit' : 'Create' }} Post-Activity Form
        </h2>
        <p class="text-gray-600 mb-6">For: <strong>{{ $event->title }}</strong></p>

        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded">
            <p class="text-sm text-blue-800">
                ℹ️ <strong>Note:</strong> This form is <strong>REQUIRED</strong>. Students must complete it before claiming their certificate.
            </p>
        </div>

        <form method="POST" action="{{ route('organizer.store-post-activity-form', $event->id) }}" id="formBuilder">
            @csrf

            <!-- Questions Container -->
            <div id="questionsContainer" class="space-y-4 mb-6">
                @if($event->postActivityForm)
                    @foreach($event->postActivityForm->questions as $index => $question)
                        <div class="question-item border border-gray-300 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-semibold text-gray-900">Question {{ $index + 1 }}</h4>
                                <button type="button" onclick="removeQuestion(this)" class="text-red-600 hover:text-red-700 text-sm">
                                    Remove
                                </button>
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                                <input type="text" 
                                       name="questions[{{ $index }}][question]" 
                                       value="{{ $question['question'] }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2" 
                                       required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Response Type *</label>
                                <select name="questions[{{ $index }}][type]" 
                                        class="w-full border border-gray-300 rounded-lg px-4 py-2" 
                                        required>
                                    <option value="text" {{ $question['type'] == 'text' ? 'selected' : '' }}>Short Text</option>
                                    <option value="textarea" {{ $question['type'] == 'textarea' ? 'selected' : '' }}>Long Text</option>
                                    <option value="rating" {{ $question['type'] == 'rating' ? 'selected' : '' }}>Rating (1-5)</option>
                                </select>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="question-item border border-gray-300 rounded-lg p-4">
                        <div class="flex justify-between items-start mb-3">
                            <h4 class="font-semibold text-gray-900">Question 1</h4>
                            <button type="button" onclick="removeQuestion(this)" class="text-red-600 hover:text-red-700 text-sm">
                                Remove
                            </button>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                            <input type="text" 
                                   name="questions[0][question]" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2" 
                                   placeholder="e.g., How would you rate this event?"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Response Type *</label>
                            <select name="questions[0][type]" 
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2" 
                                    required>
                                <option value="text">Short Text</option>
                                <option value="textarea">Long Text</option>
                                <option value="rating">Rating (1-5)</option>
                            </select>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Add Question Button -->
            <button type="button" 
                    onclick="addQuestion()" 
                    class="mb-6 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                + Add Question
            </button>

            <!-- HIDDEN INPUT - Always set to required -->
            <input type="hidden" name="is_required" value="1">

            <!-- Submit Buttons -->
            <div class="flex gap-4">
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    {{ $event->postActivityForm ? 'Update Form' : 'Create Form' }}
                </button>
                <a href="{{ route('organizer.event-details', $event->id) }}" 
                   class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
let questionCount = {{ $event->postActivityForm ? count($event->postActivityForm->questions) : 1 }};

function addQuestion() {
    const container = document.getElementById('questionsContainer');
    const questionHtml = `
        <div class="question-item border border-gray-300 rounded-lg p-4">
            <div class="flex justify-between items-start mb-3">
                <h4 class="font-semibold text-gray-900">Question ${questionCount + 1}</h4>
                <button type="button" onclick="removeQuestion(this)" class="text-red-600 hover:text-red-700 text-sm">
                    Remove
                </button>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                <input type="text" 
                       name="questions[${questionCount}][question]" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2" 
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Response Type *</label>
                <select name="questions[${questionCount}][type]" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2" 
                        required>
                    <option value="text">Short Text</option>
                    <option value="textarea">Long Text</option>
                    <option value="rating">Rating (1-5)</option>
                </select>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', questionHtml);
    questionCount++;
}

function removeQuestion(button) {
    const container = document.getElementById('questionsContainer');
    if (container.children.length > 1) {
        button.closest('.question-item').remove();
        // Renumber questions
        const questions = container.querySelectorAll('.question-item');
        questions.forEach((q, index) => {
            q.querySelector('h4').textContent = `Question ${index + 1}`;
        });
    } else {
        alert('You must have at least one question.');
    }
}
</script>

@endsection