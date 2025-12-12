<?php

namespace App\Http\Controllers;

use App\Repositories\OrganizerRepositoryInterface;
use Illuminate\Http\Request;

class OrganizerController extends Controller
{
    protected $organizerRepository;

    public function __construct(OrganizerRepositoryInterface $organizerRepository)
    {
        $this->organizerRepository = $organizerRepository;
    }
    public function index()
    {
        $organizers = $this->organizerRepository->getAllPaginated(10);

        return view('organizers.index', compact('organizers'));
    }

    public function create()
    {
        return view('organizers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email' => 'required|email|unique:organizers,email',
            'phone' => 'required|string|max:50',
        ]);

        $this->organizerRepository->create($validated);

        return redirect()->route('organizers.index')
            ->with('success', 'Organizer created successfully!');
    }

    public function show($id)
    {
        $organizer = $this->organizerRepository->find($id);
        return view('organizers.show', compact('organizer'));
    }

    public function edit($id)
    {
        $organizer = $this->organizerRepository->find($id);
        return view('organizers.edit', compact('organizer'));
    }

    public function update(Request $request, $id)
    {
        $organizer = $this->organizerRepository->find($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email' => 'required|email|unique:organizers,email,' . $organizer->id,
            'phone' => 'required|string|max:50',
        ]);

        $this->organizerRepository->update($id, $validated);

        return redirect()->route('organizers.index');
    }

    public function destroy($id)
    {
        $this->organizerRepository->delete($id);

        return redirect()->route('organizers.index')
            ->with('success', 'Organizer deleted successfully!');
    }
}
