@extends('layout.app')

@section('content')
    <h1>Edit Event</h1>

    <form action="{{ route('events.update', $event->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('events._form')

        <button type="submit">Update</button>
    </form>
@endsection
