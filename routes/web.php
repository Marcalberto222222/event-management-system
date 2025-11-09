<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Organizer\OrganizerController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

// ============================================
// PUBLIC ROUTES (No Login Required)
// ============================================
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/events/{id}', [PublicController::class, 'show'])->name('event.details');

// ============================================
// STUDENT ROUTES (Auth Required)
// ============================================
Route::middleware(['auth'])->prefix('student')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::post('/events/{id}/register', [StudentController::class, 'registerForEvent'])->name('student.register-event');
    Route::get('/my-events', [StudentController::class, 'myEvents'])->name('student.my-events');
    Route::post('/registrations/{id}/cancel', [StudentController::class, 'cancelRegistration'])->name('student.cancel-registration');
    Route::get('/attendance', [StudentController::class, 'attendanceHistory'])->name('student.attendance');
    Route::get('/certificates', [StudentController::class, 'myCertificates'])->name('student.certificates');
    Route::post('/certificates/{id}/claim', [StudentController::class, 'claimCertificate'])->name('student.claim-certificate');
    
    // Post-Activity Form
    Route::get('/post-activity-form/{id}', [StudentController::class, 'showPostActivityForm'])->name('student.post-activity-form');
    Route::post('/post-activity-form/{id}', [StudentController::class, 'submitPostActivityForm'])->name('student.submit-post-activity-form');
});

// ============================================
// ORGANIZER ROUTES (Auth Required)
// ============================================
Route::middleware(['auth'])->prefix('organizer')->group(function () {
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('organizer.dashboard');
    
    // Events
    Route::get('/my-events', [OrganizerController::class, 'myEvents'])->name('organizer.my-events');
    Route::get('/events/create', [OrganizerController::class, 'createEventForm'])->name('organizer.create-event');
    Route::post('/events', [OrganizerController::class, 'storeEvent'])->name('organizer.store-event');
    Route::get('/events/{id}', [OrganizerController::class, 'eventDetails'])->name('organizer.event-details');
    Route::get('/events/{id}/edit', [OrganizerController::class, 'editEventForm'])->name('organizer.edit-event');
    Route::put('/events/{id}', [OrganizerController::class, 'updateEvent'])->name('organizer.update-event');
    Route::delete('/events/{id}', [OrganizerController::class, 'deleteEvent'])->name('organizer.delete-event');
    
    // Check-in
    Route::post('/events/{id}/check-in', [OrganizerController::class, 'checkInStudent'])->name('organizer.check-in');
    
    // Post-Activity Forms
    Route::get('/events/{id}/post-activity-form', [OrganizerController::class, 'createPostActivityForm'])->name('organizer.create-post-activity-form');
    Route::post('/events/{id}/post-activity-form', [OrganizerController::class, 'storePostActivityForm'])->name('organizer.store-post-activity-form');
    
    // Organization
    Route::get('/organization', [OrganizerController::class, 'organizationProfile'])->name('organizer.organization');
    Route::put('/organization', [OrganizerController::class, 'updateOrganization'])->name('organizer.update-organization');

    // Cancellation
    Route::get('/events/{id}/cancel', [OrganizerController::class, 'requestCancellation'])->name('organizer.request-cancellation');
    Route::post('/events/{id}/cancel', [OrganizerController::class, 'storeCancellationRequest'])->name('organizer.store-cancellation');

    // Reports
    Route::get('/reports', [OrganizerController::class, 'reports'])->name('organizer.reports');
    Route::get('/events/{id}/report', [OrganizerController::class, 'eventReport'])->name('organizer.event-report');

    // Cancellation
Route::get('/events/{id}/cancel', [OrganizerController::class, 'requestCancellation'])->name('organizer.request-cancellation');
Route::post('/events/{id}/cancel', [OrganizerController::class, 'storeCancellationRequest'])->name('organizer.store-cancellation');

// Reports
Route::get('/reports', [OrganizerController::class, 'reports'])->name('organizer.reports');
Route::get('/events/{id}/report', [OrganizerController::class, 'eventReport'])->name('organizer.event-report');
});

// ============================================
// SUPER ADMIN ROUTES (Auth Required)
// ============================================
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminController::class, 'createUserForm'])->name('admin.create-user');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.store-user');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUserForm'])->name('admin.edit-user');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('admin.update-user');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.delete-user');
    Route::post('/users/{id}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('admin.toggle-user-status');
    
    // Organizer Management
    Route::get('/organizers', [AdminController::class, 'organizers'])->name('admin.organizers');
    Route::get('/organizers/{id}', [AdminController::class, 'organizerDetails'])->name('admin.organizer-details');
    
    // Event Management
    Route::get('/events', [AdminController::class, 'events'])->name('admin.events');
    Route::get('/events/{id}', [AdminController::class, 'eventDetails'])->name('admin.event-details');
    Route::delete('/events/{id}', [AdminController::class, 'deleteEvent'])->name('admin.delete-event');
    
    // System Settings & Reports
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');

    // Inside admin middleware group, add:

// Cancellation Requests
Route::get('/cancellation-requests', [AdminController::class, 'cancellationRequests'])->name('admin.cancellation-requests');
Route::post('/cancellations/{id}/approve', [AdminController::class, 'approveCancellation'])->name('admin.approve-cancellation');
Route::post('/cancellations/{id}/reject', [AdminController::class, 'rejectCancellation'])->name('admin.reject-cancellation');

// Audit Trail (replaces settings)
Route::get('/audit-trail', [AdminController::class, 'auditTrail'])->name('admin.audit-trail');

// Event Report
Route::get('/events/{id}/report', [AdminController::class, 'eventReport'])->name('admin.event-report');
});

// ============================================
// AUTH ROUTES (Laravel Breeze)
// ============================================
require __DIR__.'/auth.php';