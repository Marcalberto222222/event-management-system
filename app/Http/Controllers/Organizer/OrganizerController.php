<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Organization;
use App\Models\Registration;
use App\Models\Attendance;
use App\Models\Certificate;          
use App\Models\PostActivityForm;
use App\Models\EventCancellation;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizerController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $organizer = Auth::user();
        $organization = $organizer->organization;

        // Stats for cards
        $upcomingEventsCount = Event::where('organizer_id', $organizer->id)
            ->where('event_date', '>=', now())
            ->where('status', 'published')
            ->count();

        $totalRegistrations = Registration::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->count();

        $pendingCertificates = Attendance::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->whereDoesntHave('student.certificates', function($query) {
            $query->whereColumn('event_id', 'attendances.event_id');
        })->count();

        // Upcoming events
        $upcomingEvents = Event::where('organizer_id', $organizer->id)
            ->where('event_date', '>=', now())
            ->latest('event_date')
            ->limit(5)
            ->get();

        // Chart Data: Event Registrations
        $events = Event::where('organizer_id', $organizer->id)
            ->withCount('registrations')
            ->orderBy('event_date', 'desc')
            ->limit(5)
            ->get();

        $eventNames = $events->pluck('title')->toArray();
        $eventRegistrations = $events->pluck('registrations_count')->toArray();

        // Chart Data: Attendance Stats
        $totalAttendances = Attendance::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->count();

        $totalCapacity = Event::where('organizer_id', $organizer->id)
            ->sum('max_capacity') ?: 100;

        $attendanceData = [
            $totalAttendances,
            $totalRegistrations - $totalAttendances,
            max(0, $totalCapacity - $totalRegistrations)
        ];

        return view('organizer.dashboard', compact(
            'upcomingEventsCount',
            'totalRegistrations',
            'pendingCertificates',
            'upcomingEvents',
            'organization',
            'eventNames',
            'eventRegistrations',
            'attendanceData'
        ));
    }

    // My Events List with Filters
    public function myEvents(Request $request)
    {
        $organizer = Auth::user();

        $query = Event::where('organizer_id', $organizer->id)
            ->withCount('registrations', 'attendances');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('event_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('event_date', '<=', $request->date_to);
        }

        $events = $query->latest()->get();

        return view('organizer.my-events', compact('events'));
    }

    // Show Create Event Form
    public function createEventForm()
    {
        $organizer = Auth::user();
        $organization = $organizer->organization;

        if (!$organization) {
            return redirect()->route('organizer.organization')
                ->with('error', 'Please complete your organization profile first.');
        }

        return view('organizer.create-event', compact('organization'));
    }

    // Store New Event
    public function storeEvent(Request $request)
    {
        $organizer = Auth::user();
        $organization = $organizer->organization;

        if (!$organization) {
            return redirect()->route('organizer.organization')
                ->with('error', 'Please complete your organization profile first.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date|after:now',
            'event_end_time' => 'required|date|after:event_date',
            'registration_start' => 'nullable|date|before:event_date',
            'registration_end' => 'nullable|date|after:registration_start|before:event_date',
            'location' => 'required|string|max:255',
            'max_capacity' => 'nullable|integer|min:1',
            'category' => 'required|string',
            'status' => 'required|in:draft,published',
        ], [
            'event_end_time.after' => 'Event end time must be after the start time.',
            'registration_start.before' => 'Registration must start before the event.',
            'registration_end.after' => 'Registration end must be after registration start.',
            'registration_end.before' => 'Registration must close before the event starts.',
        ]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'organization_id' => $organization->id,
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'event_end_time' => $request->event_end_time,
            'registration_start' => $request->registration_start,
            'registration_end' => $request->registration_end,
            'location' => $request->location,
            'max_capacity' => $request->max_capacity,
            'category' => $request->category,
            'status' => $request->status,
        ]);

        // Log to audit trail
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'model_type' => 'Event',
            'model_id' => $event->id,
            'new_values' => [
                'title' => $event->title,
                'event_date' => $event->event_date,
                'status' => $event->status
            ],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('organizer.my-events')
            ->with('success', 'Event created successfully!');
    }

    // Show Edit Event Form
    public function editEventForm($id)
    {
        $event = Event::where('id', $id)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        return view('organizer.edit-event', compact('event'));
    }

    // Update Event
    public function updateEvent(Request $request, $id)
    {
        $event = Event::where('id', $id)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'event_end_time' => 'required|date|after:event_date',
            'registration_start' => 'nullable|date|before:event_date',
            'registration_end' => 'nullable|date|after:registration_start|before:event_date',
            'location' => 'required|string|max:255',
            'max_capacity' => 'nullable|integer|min:1',
            'category' => 'required|string',
            'status' => 'required|in:draft,published,completed,cancelled',
        ]);

        $oldValues = $event->only(['title', 'event_date', 'status', 'location']);

        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'event_end_time' => $request->event_end_time,
            'registration_start' => $request->registration_start,
            'registration_end' => $request->registration_end,
            'location' => $request->location,
            'max_capacity' => $request->max_capacity,
            'category' => $request->category,
            'status' => $request->status,
        ]);

        // Log to audit trail
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'Event',
            'model_id' => $event->id,
            'old_values' => $oldValues,
            'new_values' => $event->only(['title', 'event_date', 'status', 'location']),
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('organizer.my-events')
            ->with('success', 'Event updated successfully!');
    }

    // Delete Event
    public function deleteEvent($id)
    {
        $event = Event::where('id', $id)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        $event->delete();

        return redirect()->route('organizer.my-events')
            ->with('success', 'Event deleted successfully!');
    }

    // Event Details
    public function eventDetails($id)
    {
        $event = Event::where('id', $id)
            ->where('organizer_id', Auth::id())
            ->with(['registrations.student', 'attendances.student', 'postActivityForm'])
            ->firstOrFail();

        return view('organizer.event-details', compact('event'));
    }

 // Check-in Student
public function checkInStudent(Request $request, $eventId)
{
    $event = Event::where('id', $eventId)
        ->where('organizer_id', Auth::id())
        ->firstOrFail();

    $request->validate([
        'student_id' => 'required|exists:users,id',
    ]);

    // Check if student is registered
    $registration = Registration::where('event_id', $eventId)
        ->where('student_id', $request->student_id)
        ->where('status', 'registered')
        ->first();

    if (!$registration) {
        return back()->with('error', 'Student is not registered for this event.');
    }

    // Check if already checked in
    $exists = Attendance::where('event_id', $eventId)
        ->where('student_id', $request->student_id)
        ->exists();

    if ($exists) {
        return back()->with('error', 'Student already checked in.');
    }

    // Create attendance record
    Attendance::create([
        'event_id' => $eventId,
        'student_id' => $request->student_id,
        'checked_in_at' => now(),
    ]);

    // Check if certificate already exists
    $certificateExists = Certificate::where('event_id', $eventId)
        ->where('student_id', $request->student_id)
        ->exists();

    if (!$certificateExists) {
        // Auto-generate certificate record
        Certificate::create([
            'event_id' => $eventId,
            'student_id' => $request->student_id,
            'form_completed' => false,
        ]);
    }

    return redirect()->route('organizer.event-details', $eventId)
        ->with('success', 'Student checked in successfully!');
}

    // Organization Profile
    public function organizationProfile()
    {
        $organizer = Auth::user();
        $organization = $organizer->organization;

        if (!$organization) {
            // Create empty organization if doesn't exist
            $organization = Organization::create([
                'user_id' => $organizer->id,
                'name' => $organizer->name . "'s Organization",
                'description' => 'Please update your organization details.',
            ]);
        }

        return view('organizer.organization', compact('organization'));
    }

    // Update Organization
    public function updateOrganization(Request $request)
    {
        $organizer = Auth::user();
        $organization = $organizer->organization;

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        $oldValues = $organization ? $organization->only(['name', 'description']) : [];

        if ($organization) {
            $organization->update([
                'name' => $request->name,
                'description' => $request->description,
                'email' => $request->email,
                'phone' => $request->phone,
                'website' => $request->website,
            ]);
        } else {
            $organization = Organization::create([
                'user_id' => $organizer->id,
                'name' => $request->name,
                'description' => $request->description,
                'email' => $request->email,
                'phone' => $request->phone,
                'website' => $request->website,
            ]);
        }

        // Log to audit trail
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $oldValues ? 'updated' : 'created',
            'model_type' => 'Organization',
            'model_id' => $organization->id,
            'old_values' => $oldValues,
            'new_values' => $organization->only(['name', 'description']),
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('organizer.organization')
            ->with('success', 'Organization profile updated successfully!');
    }

    // Create Post-Activity Form
    public function createPostActivityForm($eventId)
    {
        $event = Event::where('id', $eventId)
            ->where('organizer_id', Auth::id())
            ->with('postActivityForm')
            ->firstOrFail();

        return view('organizer.create-post-activity-form', compact('event'));
    }


// Store Post-Activity Form
public function storePostActivityForm(Request $request, $eventId)
{
    $event = Event::where('id', $eventId)
        ->where('organizer_id', Auth::id())
        ->firstOrFail();

    $request->validate([
        'questions' => 'required|array|min:1',
        'questions.*.question' => 'required|string',
        'questions.*.type' => 'required|in:text,textarea,rating',
    ]);

    // Delete existing form if any
    if ($event->postActivityForm) {
        $event->postActivityForm->delete();
    }

    // Create new form - ALWAYS REQUIRED
    PostActivityForm::create([
        'event_id' => $eventId,
        'questions' => $request->questions,
        'is_required' => true, // ALWAYS TRUE NOW!
    ]);

    return redirect()->route('organizer.event-details', $eventId)
        ->with('success', 'Post-activity form created successfully! Students must complete it to claim certificates.');
}

    // Request Event Cancellation
    public function requestCancellation($eventId)
    {
        $event = Event::where('id', $eventId)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        return view('organizer.request-cancellation', compact('event'));
    }

    // Store Cancellation Request
    public function storeCancellationRequest(Request $request, $eventId)
    {
        $request->validate([
            'reason' => 'required|string|min:10',
        ]);

        $event = Event::where('id', $eventId)
            ->where('organizer_id', Auth::id())
            ->firstOrFail();

        // Check if already has pending cancellation
        $existing = EventCancellation::where('event_id', $eventId)
            ->where('status', 'pending')
            ->exists();

        if ($existing) {
            return back()->with('error', 'A cancellation request is already pending for this event.');
        }

        EventCancellation::create([
            'event_id' => $eventId,
            'organizer_id' => Auth::id(),
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('organizer.my-events')
            ->with('success', 'Cancellation request submitted. Waiting for admin approval.');
    }

    // Event Report
    public function eventReport($eventId)
    {
        $event = Event::where('id', $eventId)
            ->where('organizer_id', Auth::id())
            ->with(['registrations.student', 'attendances.student'])
            ->firstOrFail();

        $registered = $event->registrations->where('status', 'registered');
        $attended = $event->attendances;
        $registeredIds = $registered->pluck('student_id');
        $attendedIds = $attended->pluck('student_id');
        $didNotAttend = $registered->whereNotIn('student_id', $attendedIds);

        return view('organizer.event-report', compact('event', 'registered', 'attended', 'didNotAttend'));
    }

    // All Reports with Filters
    public function reports(Request $request)
    {
        $organizer = Auth::user();
        
        $query = Event::where('organizer_id', $organizer->id)
            ->withCount(['registrations', 'attendances']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('event_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('event_date', '<=', $request->date_to);
        }

        $events = $query->latest('event_date')->get();

        return view('organizer.reports', compact('events'));
    }
}