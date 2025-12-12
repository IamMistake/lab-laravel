@extends('layout.app')

@section('content')
    <h1>{{ $event->title }}</h1>

    <div class="card p-3 mt-3">
        <p><strong>Description:</strong><br> {{ $event->description }}</p>

        <p><strong>Type:</strong> {{ $event->type }}</p>

        <p><strong>Date:</strong> {{ $event->date->format('d.m.Y') }}</p>

        <p><strong>Organizer:</strong>
            <a href="{{ route('organizers.show', $event->organizer->id) }}">
                {{ $event->organizer->name }}
            </a>
        </p>
    </div>

    <div class="mt-4">
        <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning">Edit</a>

        <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Delete this event?')">
                Delete
            </button>
        </form>

        <a href="{{ route('events.index') }}" class="btn btn-secondary">Back</a>
    </div>
@endsection
