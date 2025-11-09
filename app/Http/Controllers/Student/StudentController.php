<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Certificate;
use App\Models\Attendance;
use App\Models\PostActivityResponse;
use App\Models\PostActivityForm;  // ADD THIS
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $student = Auth::user();

        // Stats for cards
        $registeredCount = Registration::where('student_id', $student->id)
            ->where('status', 'registered')
            ->count();

        $attendedCount = Attendance::where('student_id', $student->id)->count();

        $availableCertificates = Certificate::where('student_id', $student->id)
            ->whereNull('claimed_at')
            ->count();

        $newEventsThisWeek = Event::where('status', 'published')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        // Upcoming registered events
        $upcomingEvents = Registration::where('student_id', $student->id)
            ->where('status', 'registered')
            ->with('event.organization')
            ->whereHas('event', function($query) {
                $query->where('event_date', '>=', now());
            })
            ->latest()
            ->limit(5)
            ->get();

        // Chart Data: Monthly Registrations
        $monthlyRegistrations = [];
        for ($i = 0; $i < 12; $i++) {
            $month = now()->startOfYear()->addMonths($i);
            $count = Registration::where('student_id', $student->id)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            $monthlyRegistrations[] = $count;
        }

        // Chart Data: Events by Category
        $categoryData = Registration::where('student_id', $student->id)
            ->where('status', 'registered')
            ->with('event')
            ->get()
            ->groupBy(function($item) {
                return $item->event->category ?? 'Uncategorized';
            })
            ->map(function($group) {
                return $group->count();
            });

        $categoryLabels = $categoryData->keys()->toArray();
        $categoryData = $categoryData->values()->toArray();

        return view('student.dashboard', compact(
            'registeredCount', 
            'attendedCount', 
            'availableCertificates', 
            'newEventsThisWeek',
            'upcomingEvents',
            'monthlyRegistrations',
            'categoryLabels',
            'categoryData'
        ));
    }

    // Register for an event
    public function registerForEvent($eventId)
    {
        $student = Auth::user();
        $event = Event::findOrFail($eventId);
    
        // Check if registration is open
        if (!$event->isRegistrationOpen()) {
            return redirect()->back()->with('error', $event->registrationStatusMessage());
        }
    
        // Check if already registered
        $exists = Registration::where('event_id', $eventId)
            ->where('student_id', $student->id)
            ->exists();
    
        if ($exists) {
            return redirect()->back()->with('error', 'You are already registered for this event.');
        }
    
        // Check capacity limit
        if ($event->max_capacity) {
            $currentRegistrations = Registration::where('event_id', $eventId)
                ->where('status', 'registered')
                ->count();
    
            if ($currentRegistrations >= $event->max_capacity) {
                return redirect()->back()->with('error', 'Sorry, this event is full. Registration capacity has been reached.');
            }
        }
    
        // Create registration
        Registration::create([
            'event_id' => $eventId,
            'student_id' => $student->id,
            'status' => 'registered',
        ]);
    
        return redirect()->route('event.details', $eventId)
            ->with('success', 'Successfully registered for the event!');
    }

    // My registered events
    public function myEvents()
    {
        $student = Auth::user();

        $registrations = Registration::where('student_id', $student->id)
            ->where('status', 'registered')
            ->with('event.organization')
            ->latest()
            ->get();

        return view('student.my-events', compact('registrations'));
    }

    // Cancel registration
    public function cancelRegistration($registrationId)
    {
        $registration = Registration::where('id', $registrationId)
            ->where('student_id', Auth::id())
            ->firstOrFail();

        $registration->update(['status' => 'cancelled']);

        return redirect()->route('student.my-events')
            ->with('success', 'Registration cancelled successfully.');
    }

    // Attendance history
    public function attendanceHistory()
    {
        $student = Auth::user();

        $attendances = Attendance::where('student_id', $student->id)
            ->with('event.organization')
            ->latest('checked_in_at')
            ->get();

        return view('student.attendance-history', compact('attendances'));
    }

    // My certificates
    public function myCertificates()
    {
        $student = Auth::user();

        // Get certificates with all needed relations
        $certificates = Certificate::where('student_id', $student->id)
            ->with([
                'event' => function($query) {
                    $query->with('organization', 'postActivityForm', 'organizer');
                }
            ])
            ->latest()
            ->get();

        return view('student.certificates', compact('certificates'));
    }

    // Show Post-Activity Form
    public function showPostActivityForm($eventId)
    {
        $student = Auth::user();
        $event = Event::with('postActivityForm')->findOrFail($eventId);

        // Check if student attended
        $attended = Attendance::where('event_id', $eventId)
            ->where('student_id', $student->id)
            ->exists();

        if (!$attended) {
            return redirect()->route('student.attendance')
                ->with('error', 'You must attend the event first before completing the form.');
        }

        // Check if already submitted
        $alreadySubmitted = PostActivityResponse::where('event_id', $eventId)
            ->where('student_id', $student->id)
            ->exists();

        if ($alreadySubmitted) {
            return redirect()->route('student.certificates')
                ->with('success', 'You have already completed this form!');
        }

        $form = $event->postActivityForm;

        if (!$form) {
            return redirect()->route('student.certificates')
                ->with('error', 'No post-activity form available for this event.');
        }

        return view('student.post-activity-form', compact('event', 'form'));
    }

    // Submit Post-Activity Form
    public function submitPostActivityForm(Request $request, $eventId)
    {
        $student = Auth::user();
        
        $request->validate([
            'responses' => 'required|array',
        ]);

        // Check if already submitted
        $alreadySubmitted = PostActivityResponse::where('event_id', $eventId)
            ->where('student_id', $student->id)
            ->exists();

        if ($alreadySubmitted) {
            return redirect()->route('student.certificates')
                ->with('error', 'You have already submitted this form.');
        }

        // Save response
        PostActivityResponse::create([
            'event_id' => $eventId,
            'student_id' => $student->id,
            'responses' => $request->responses,
            'submitted_at' => now(),
        ]);

        // Update certificate to mark form as completed
        $certificate = Certificate::where('event_id', $eventId)
            ->where('student_id', $student->id)
            ->first();

        if ($certificate) {
            $certificate->update(['form_completed' => true]);
        }

        return redirect()->route('student.certificates')
            ->with('success', 'Thank you for your feedback! You can now claim your certificate.');
    }

  // Claim Certificate (with debug)
public function claimCertificate($certificateId)
{
    $certificate = Certificate::where('id', $certificateId)
        ->where('student_id', Auth::id())
        ->with('event.postActivityForm', 'event.organization', 'event.organizer')
        ->firstOrFail();

    $form = $certificate->event->postActivityForm;
    
    if ($form && !$certificate->form_completed) {
        return redirect()->route('student.post-activity-form', $certificate->event_id)
            ->with('error', 'Please complete the required post-activity form before claiming your certificate.');
    }

    if (!$certificate->claimed_at) {
        // Prepare data
        $student = Auth::user();
        $event = $certificate->event;
        $date = now();

        // DEBUG: Check if data exists
        \Log::info('Certificate Data:', [
            'student_name' => $student->name,
            'event_title' => $event->title,
            'org_name' => $event->organization->name ?? 'N/A',
            'organizer_name' => $event->organizer->name ?? 'N/A',
        ]);

        // Generate PDF
        $pdf = PDF::loadView('certificates.template', [
            'student' => $student,
            'event' => $event,
            'date' => $date
        ]);

        // Set paper size
        $pdf->setPaper('a4', 'landscape');

        // Save PDF
        $filename = 'certificate_' . $certificate->id . '_' . time() . '.pdf';
        $path = 'certificates/' . $filename;
        
        Storage::disk('public')->put($path, $pdf->output());

        // Update certificate
        $certificate->update([
            'claimed_at' => now(),
            'certificate_file' => $path
        ]);
    }

    // Download the certificate
    return Storage::disk('public')->download($certificate->certificate_file);
}
}