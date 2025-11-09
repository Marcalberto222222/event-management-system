<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Homepage
    public function index(Request $request)
    {
        $query = Event::where('status', 'published')
            ->where('event_date', '>=', now())
            ->with(['organization', 'organizer'])
            ->withCount('registrations');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Sort
        $sortBy = $request->get('sort', 'date');
        if ($sortBy === 'date') {
            $query->orderBy('event_date', 'asc');
        } elseif ($sortBy === 'popular') {
            $query->orderBy('registrations_count', 'desc');
        } elseif ($sortBy === 'recent') {
            $query->latest();
        }

        $events = $query->paginate(9);

        // Get categories for filter
        $categories = Event::where('status', 'published')
            ->where('event_date', '>=', now())
            ->distinct()
            ->pluck('category')
            ->filter();

        // Statistics
        $totalEvents = Event::where('status', 'published')
            ->where('event_date', '>=', now())
            ->count();

        $totalOrganizations = Event::where('status', 'published')
            ->where('event_date', '>=', now())
            ->distinct('organization_id')
            ->count('organization_id');

        return view('public.index', compact('events', 'categories', 'totalEvents', 'totalOrganizations'));
    }

    // Event Details
    public function show($id)
    {
        $event = Event::with(['organization', 'organizer'])
            ->withCount('registrations')
            ->findOrFail($id);

        return view('public.event-details', compact('event'));
    }
}