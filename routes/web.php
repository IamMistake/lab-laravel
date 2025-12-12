<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\EventController;

Route::get('/', function() {
    return redirect()->route('events.index');
});

Route::resource('organizers', OrganizerController::class);
Route::resource('events', EventController::class);


