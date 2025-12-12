@extends('layout.app')

@section('content')
    <h1>Create Organizer</h1>

    <form action="{{ route('organizers.store') }}" method="POST">
        @csrf
        @include('organizers._form')

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
@endsection
