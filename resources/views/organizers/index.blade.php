@extends('layout.app')

@section('content')
    <div>
        <h1>Organizers</h1>
        <a href="{{ route('organizers.create') }}">New Organizer</a>
    </div>

    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($organizers as $org)
            <tr>
                <td>{{ $org->id }}</td>
                <td>{{ $org->full_name }}</td>
                <td>{{ $org->email }}</td>
                <td>{{ $org->phone }}</td>
                <td>
                    <a href="{{ route('organizers.edit', $org) }}">Edit</a>
                    <form action="{{ route('organizers.destroy', $org) }}" method="POST" style="display: inline;"
                          onsubmit="return confirm('Delete organizer?');">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div>
        {{ $organizers->links() }}
    </div>
@endsection
