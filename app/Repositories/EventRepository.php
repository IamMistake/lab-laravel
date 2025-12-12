<?php

namespace App\Repositories;

use App\Models\Event;

class EventRepository implements EventRepositoryInterface
{
    public function all()
    {
        return Event::with('organizer')->get();
    }

    public function getAllPaginated($perPage = 10, $filters = [])
    {
        $query = Event::with('organizer');

        if (isset($filters['name']) && !empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function find($id)
    {
        return Event::with('organizer')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Event::create($data);
    }

    public function update($id, array $data)
    {
        $event = Event::findOrFail($id);
        $event->update($data);
        return $event;
    }

    public function delete($id)
    {
        $event = Event::findOrFail($id);
        return $event->delete();
    }
}
