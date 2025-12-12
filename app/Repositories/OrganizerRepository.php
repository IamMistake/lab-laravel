<?php

namespace App\Repositories;

use App\Models\Organizer;

class OrganizerRepository implements OrganizerRepositoryInterface
{
    public function all()
    {
        return Organizer::with('events')->get();
    }

    public function getAllPaginated($perPage = 10)
    {
        return Organizer::paginate($perPage);
    }

    public function find($id)
    {
        return Organizer::with('events')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Organizer::create($data);
    }

    public function update($id, array $data)
    {
        $organizer = Organizer::findOrFail($id);
        $organizer->update($data);
        return $organizer;
    }

    public function delete($id)
    {
        $organizer = Organizer::findOrFail($id);
        return $organizer->delete();
    }
}
