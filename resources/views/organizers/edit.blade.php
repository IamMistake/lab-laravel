@extends('layout.app')

@section('content')
    <h1>Edit Organizer</h1>

    <form action="{{ route('organizers.update', $organizer->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('organizers._form')

        <button type="submit">Update</button>
    </form>
@endsection
