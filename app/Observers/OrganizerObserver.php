<?php

namespace App\Observers;

use App\Models\Organizer;
use Illuminate\Support\Facades\Log;

class OrganizerObserver
{
    public function created(Organizer $organizer)
    {
        session()->flash('message', "Нов организатор е креиран: {$organizer->name}");
    }

    public function updated(Organizer $organizer)
    {
        Log::info("Организатор ажуриран: {$organizer->id}");
    }

    public function deleted(Organizer $organizer)
    {
        Log::warning("Организатор избришан: {$organizer->id}");
    }
}

