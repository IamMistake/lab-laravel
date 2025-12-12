<?php

namespace App\Http\Controllers;

use App\Repositories\EventRepositoryInterface;
use App\Repositories\OrganizerRepositoryInterface;
use Illuminate\Http\Request;

class EventController extends Controller
{
    protected $eventRepository;
    protected $organizerRepository;

    public function __construct(EventRepositoryInterface $eventRepository, OrganizerRepositoryInterface $organizerRepository)
    {
        $this->eventRepository = $eventRepository;
        $this->organizerRepository = $organizerRepository;
    }
    public function index(Request $request)
    {
        $filters = $request->only(['name']);
        $events = $this->eventRepository->getAllPaginated(10, $filters);

        return view('events.index', compact('events'));
    }

    public function create()
    {
        $organizers = $this->organizerRepository->all();
        return view('events.create', compact('organizers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'type'        => 'required|string|max:100',
            'date'        => 'required|date|after:today',
            'organizer_id' => 'required|exists:organizers,id',
        ]);

        $this->eventRepository->create($validated);

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }

    public function show($id)
    {
        $event = $this->eventRepository->find($id);

        return view('events.show', compact('event'));
    }

    public function edit($id)
    {
        $event = $this->eventRepository->find($id);
        $organizers = $this->organizerRepository->all();

        return view('events.edit', compact('event', 'organizers'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'type'        => 'required|string|max:100',
            'date'        => 'required|date|after:today',
            'organizer_id' => 'required|exists:organizers,id',
        ]);

        $this->eventRepository->update($id, $validated);

        return redirect()->route('events.show', $id)
            ->with('success', 'Event updated successfully!');
    }

    public function destroy($id)
    {
        $this->eventRepository->delete($id);

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully!');
    }
}
