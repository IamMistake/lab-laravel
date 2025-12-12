<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organizer;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of events.
     */
    public function index(Request $request)
    {
        $query = Event::with('organizer');

        // Check if a name filter is present
        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $events = $query->paginate(10)->withQueryString(); // preserve filter in pagination

        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $organizers = Organizer::all();
        return view('events.create', compact('organizers'));
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'type'        => 'required|string|max:100',
            'date'        => 'required|date|after:today',
            'organizer_id' => 'required|exists:organizers,id',
        ]);

        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }

    /**
     * Display an event.
     */
    public function show(Event $event)
    {
        $event->load('organizer');

        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing an event.
     */
    public function edit(Event $event)
    {
        $organizers = Organizer::all();

        return view('events.edit', compact('event', 'organizers'));
    }

    /**
     * Update an existing event.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'type'        => 'required|string|max:100',
            'date'        => 'required|date|after:today',
            'organizer_id' => 'required|exists:organizers,id',
        ]);

        $event->update($validated);

        return redirect()->route('events.show', $event->id)
            ->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the event.
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully!');
    }
}
