@extends('layout.app')

@section('content')
    <h1>Create Event</h1>

    <form action="{{ route('events.store') }}" method="POST">
        @csrf
        @include('events._form')

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
@endsection
