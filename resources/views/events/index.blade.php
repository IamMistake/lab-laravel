@extends('layout.app')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Events</h1>
        <form method="GET" action="{{ route('events.index') }}" class="mb-4">
            <input type="text" name="name" value="{{ request('name') }}" placeholder="Search by name" class="form-control w-1/3 d-inline">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
        <a href="{{ route('events.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">New Event</a>
    </div>

    <div class="grid grid-cols-1 gap-4">
        @foreach($events as $event)
            <div class="bg-white p-4 rounded shadow">
                <div class="flex justify-between">
                    <div>
                        <h3 class="font-semibold"><a href="{{ route('events.show', $event) }}">{{ $event->name }}</a>
                        </h3>
                        <div class="text-sm text-gray-600">{{ $event->date->format('Y-m-d') }}
                            — {{ $event->type }}</div>
                        <div class="text-sm mt-2">Organizer: <a class="text-blue-600"
                                                                href="{{ route('organizers.show', $event->organizer) }}">{{ $event->organizer->full_name }}</a>
                        </div>
                    </div>
                    <div class="text-right">
                        <a href="{{ route('events.edit', $event) }}" class="text-yellow-600">Edit</a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline-block ml-2"
                              onsubmit="return confirm('Delete event?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $events->appends(request()->query())->links() }}
    </div>
@endsection
