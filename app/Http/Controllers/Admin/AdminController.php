<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use App\Models\Organization;
use App\Models\Registration;
use App\Models\EventCancellation;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        // Stats for cards
        $totalUsers = User::count();
        $totalOrganizers = User::where('role', 'organizer')->count();
        $totalEvents = Event::count();
        $activeEventsToday = Event::whereDate('event_date', today())->count();
    
        // Recent activity
        $recentUsers = User::latest()->limit(5)->get();
        $recentEvents = Event::with('organization')->latest()->limit(5)->get();
    
        // Chart Data: Monthly User Growth
        $monthlyStudents = [];
        $monthlyOrganizers = [];
        
        for ($i = 0; $i < 12; $i++) {
            $month = now()->startOfYear()->addMonths($i);
            
            $monthlyStudents[] = User::where('role', 'student')
                ->whereYear('created_at', '<=', $month->year)
                ->whereMonth('created_at', '<=', $month->month)
                ->count();
                
            $monthlyOrganizers[] = User::where('role', 'organizer')
                ->whereYear('created_at', '<=', $month->year)
                ->whereMonth('created_at', '<=', $month->month)
                ->count();
        }
    
        // Chart Data: Event Status Distribution
        $eventStatusData = [
            Event::where('status', 'published')->count(),
            Event::where('status', 'completed')->count(),
            Event::where('status', 'cancelled')->count(),
            Event::where('status', 'draft')->count(),
        ];
    
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalOrganizers',
            'totalEvents',
            'activeEventsToday',
            'recentUsers',
            'recentEvents',
            'monthlyStudents',
            'monthlyOrganizers',
            'eventStatusData'
        ));
    }

    // User Management - List All Users
  // User Management - List All Users WITH FILTERS
public function users(Request $request)
{
    if (!auth()->check() || auth()->user()->role !== 'super_admin') {
        abort(403, 'Unauthorized. Super Admin access only.');
    }

    $query = User::with('organization');

    // Filter by role
    if ($request->filled('role')) {
        $query->where('role', $request->role);
    }

    // Filter by status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('student_id', 'like', "%{$search}%");
        });
    }

    $users = $query->latest()->get();

    return view('admin.users', compact('users'));
}

    // Create User Form
    public function createUserForm()
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        return view('admin.create-user');
    }

    // Store New User
    public function storeUser(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }
    
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:super_admin,organizer,student',
            'student_id' => 'nullable|string|max:255',
        ]);
    
        // Check if trying to create super admin
        if ($request->role === 'super_admin') {
            $superAdminCount = User::where('role', 'super_admin')
                ->where('status', 'active')
                ->count();
    
            if ($superAdminCount >= 2) {
                return back()->with('error', 'Maximum of 2 active Super Admins allowed. Please deactivate one before creating another.');
            }
        }
    
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'student_id' => $request->student_id,
            'status' => 'active',
        ]);
    
        // If organizer, create organization
        if ($request->role === 'organizer') {
            Organization::create([
                'user_id' => $user->id,
                'name' => $request->name . "'s Organization",
                'description' => 'Organization profile - please update details.',
            ]);
        }
    
        // Log to audit trail
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'model_type' => 'User',
            'model_id' => $user->id,
            'new_values' => ['name' => $user->name, 'email' => $user->email, 'role' => $user->role],
            'ip_address' => request()->ip(),
        ]);
    
        return redirect()->route('admin.users')->with('success', 'User created successfully!');
    }

       

    // Edit User Form
    public function editUserForm($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $user = User::findOrFail($id);
        return view('admin.edit-user', compact('user'));
    }

    // Update User
    public function updateUser(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }
    
        $user = User::findOrFail($id);
    
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:super_admin,organizer,student',
            'status' => 'required|in:active,suspended',
            'student_id' => 'nullable|string|max:255',
        ]);
    
        // Check if changing to super admin
        if ($request->role === 'super_admin' && $user->role !== 'super_admin') {
            $superAdminCount = User::where('role', 'super_admin')
                ->where('status', 'active')
                ->where('id', '!=', $id)
                ->count();
    
            if ($superAdminCount >= 2) {
                return back()->with('error', 'Maximum of 2 active Super Admins allowed.');
            }
        }
    
        $oldValues = $user->only(['name', 'email', 'role', 'status']);
    
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status,
            'student_id' => $request->student_id,
        ]);
    
        // Log to audit trail
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'User',
            'model_id' => $user->id,
            'old_values' => $oldValues,
            'new_values' => $user->only(['name', 'email', 'role', 'status']),
            'ip_address' => request()->ip(),
        ]);
    
        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }

    // Delete User
    public function deleteUser($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $user = User::findOrFail($id);
        
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account!');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }

    // Suspend/Activate User
    public function toggleUserStatus($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $user = User::findOrFail($id);
        
        $user->update([
            'status' => $user->status === 'active' ? 'suspended' : 'active'
        ]);

        return back()->with('success', 'User status updated successfully!');
    }

    // Organizer Management
    public function organizers()
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $organizers = User::where('role', 'organizer')
            ->with(['organization', 'events'])
            ->withCount('events')
            ->latest()
            ->get();

        return view('admin.organizers', compact('organizers'));
    }

    // View Organizer Details
    public function organizerDetails($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $organizer = User::where('role', 'organizer')
            ->with(['organization', 'events'])
            ->findOrFail($id);

        return view('admin.organizer-details', compact('organizer'));
    }

    // All Events Management WITH FILTERS (FIXED - removed duplicate)
    public function events(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $query = Event::with(['organization', 'organizer'])
            ->withCount(['registrations', 'attendances']);

        // Filter by organization
        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query->latest()->get();
        
        $organizations = Organization::all();

        return view('admin.events', compact('events', 'organizations'));
    }

    // View Event Details
    public function eventDetails($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $event = Event::with(['organization', 'organizer', 'registrations.student', 'attendances.student'])
            ->findOrFail($id);

        return view('admin.event-details', compact('event'));
    }

    // Delete Event
    public function deleteEvent($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->route('admin.events')->with('success', 'Event deleted successfully!');
    }

    // Reports & Analytics
  // Reports & Analytics with Filters
public function reports(Request $request)
{
    if (!auth()->check() || auth()->user()->role !== 'super_admin') {
        abort(403, 'Unauthorized. Super Admin access only.');
    }

    $query = Event::with(['organization', 'organizer'])
        ->withCount(['registrations', 'attendances']);

    // Filter by organization
    if ($request->filled('organization_id')) {
        $query->where('organization_id', $request->organization_id);
    }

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
    
    $organizations = \App\Models\Organization::all();

    return view('admin.reports', compact('events', 'organizations'));
}

    // Pending Cancellation Requests
    public function cancellationRequests()
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $requests = EventCancellation::with(['event', 'organizer'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.cancellation-requests', compact('requests'));
    }

    // Approve Cancellation
    public function approveCancellation($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $request = EventCancellation::findOrFail($id);
        
        $request->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // Update event status to cancelled
        $request->event->update(['status' => 'cancelled']);

        // Log to audit trail
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'approved_cancellation',
            'model_type' => 'Event',
            'model_id' => $request->event_id,
            'old_values' => ['status' => 'published'],
            'new_values' => ['status' => 'cancelled', 'reason' => $request->reason],
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Event cancellation approved.');
    }

    // Reject Cancellation
    public function rejectCancellation(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $cancellation = EventCancellation::findOrFail($id);
        
        $cancellation->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Event cancellation rejected.');
    }

    // Audit Trail
    public function auditTrail(Request $request)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $query = AuditLog::with('user')->latest();

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by model type
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50);
        
        $users = User::where('role', '!=', 'student')->get();

        return view('admin.audit-trail', compact('logs', 'users'));
    }

    // Event Report for Admin
    public function eventReport($id)
    {
        if (!auth()->check() || auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized. Super Admin access only.');
        }

        $event = Event::with(['registrations.student', 'attendances.student', 'organization'])
            ->findOrFail($id);

        $registered = $event->registrations->where('status', 'registered');
        $attended = $event->attendances;
        $registeredIds = $registered->pluck('student_id');
        $attendedIds = $attended->pluck('student_id');
        $didNotAttend = $registered->whereNotIn('student_id', $attendedIds);

        return view('admin.event-report', compact('event', 'registered', 'attended', 'didNotAttend'));
    }
}