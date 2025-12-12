@extends('layout.app')

@section('content')
    <h1>{{ $organizer->first_name }} {{ $organizer->last_name }}</h1>
    <p>Email: {{ $organizer->email }}</p>
    <p>Phone: {{ $organizer->phone }}</p>

    <h2 class="mt-4">Events organized:</h2>

    @if($organizer->events->isEmpty())
        <p>No events yet.</p>
    @else
        <ul>
            @foreach($organizer->events as $event)
                <li>
                    <a href="{{ route('events.show', $event->id) }}">
                        {{ $event->name }}
                    </a> — {{ $event->date->format('Y-m-d') }}
                </li>
            @endforeach
        </ul>
    @endif

@endsection
