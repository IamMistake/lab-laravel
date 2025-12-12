@extends('layout.app')

@section('content')
    <div>
        <h1>Events</h1>
        <form method="GET" action="{{ route('events.index') }}">
            <input type="text" name="name" value="{{ request('name') }}" placeholder="Search by name">
            <button type="submit">Search</button>
        </form>
        <a href="{{ route('events.create') }}">New Event</a>
    </div>

    <div>
        @foreach($events as $event)
            <div style="border: 1px solid #ccc; padding: 10px; margin: 10px 0;">
                <div>
                    <h3><a href="{{ route('events.show', $event) }}">{{ $event->name }}</a></h3>
                    <div>{{ $event->date->format('Y-m-d') }} — {{ $event->type }}</div>
                    <div>Organizer: <a href="{{ route('organizers.show', $event->organizer) }}">{{ $event->organizer->full_name }}</a></div>
                </div>
                <div>
                    <a href="{{ route('events.edit', $event) }}">Edit</a>
                    <form action="{{ route('events.destroy', $event) }}" method="POST" style="display: inline;"
                          onsubmit="return confirm('Delete event?');">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div>
        {{ $events->appends(request()->query())->links() }}
    </div>
@endsection
