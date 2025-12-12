<?php

namespace App\Observers;

use App\Models\Event;
use Illuminate\Support\Facades\Log;

class EventObserver
{
    public function created(Event $event)
    {
        session()->flash('message', "Нов настан е додаден: {$event->name}");
    }

    public function updated(Event $event)
    {
        Log::info("Настан ажуриран: {$event->id}");
    }

    public function deleted(Event $event)
    {
        Log::warning("Настан откажан: {$event->id}");
    }
}
