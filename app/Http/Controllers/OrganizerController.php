<?php

namespace App\Http\Controllers;

use App\Models\Organizer;
use Illuminate\Http\Request;

class OrganizerController extends Controller
{
    /**
     * Display a listing of all organizers.
     */
    public function index()
    {
        $organizers = Organizer::paginate(10);

        return view('organizers.index', compact('organizers'));
    }

    /**
     * Show the form for creating a new organizer.
     */
    public function create()
    {
        return view('organizers.create');
    }

    /**
     * Store a newly created organizer.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email' => 'required|email|unique:organizers,email',
            'phone' => 'required|string|max:50',
        ]);

        Organizer::create($validated);

        return redirect()->route('organizers.index')
            ->with('success', 'Organizer created successfully!');
    }

    /**
     * Display a single organizer and their events.
     */
    public function show(Organizer $organizer)
    {
        $organizer->loadMissing('events');
        return view('organizers.show', compact('organizer'));
    }

    /**
     * Show the form for editing an organizer.
     */
    public function edit(Organizer $organizer)
    {
        return view('organizers.edit', compact('organizer'));
    }

    /**
     * Update an organizer.
     */
    public function update(Request $request, Organizer $organizer)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email' => 'required|email|unique:organizers,email,' . $organizer->id,
            'phone' => 'required|string|max:50',
        ]);

        $organizer->update($validated);

        return redirect()->route('organizers.index');
    }

    /**
     * Delete an organizer.
     */
    public function destroy(Organizer $organizer)
    {
        $organizer->delete();

        return redirect()->route('organizers.index')
            ->with('success', 'Organizer deleted successfully!');
    }
}
