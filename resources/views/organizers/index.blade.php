@extends('layout.app')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Organizers</h1>
        <a href="{{ route('organizers.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">New Organizer</a>
    </div>

    <table class="w-full bg-white shadow rounded">
        <thead>
        <tr class="text-left">
            <th class="p-3">#</th>
            <th class="p-3">Name</th>
            <th class="p-3">Email</th>
            <th class="p-3">Phone</th>
            <th class="p-3">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($organizers as $org)
            <tr class="border-t">
                <td class="p-3">{{ $org->id }}</td>
                <td class="p-3">{{ $org->full_name }}</td>
                <td class="p-3">{{ $org->email }}</td>
                <td class="p-3">{{ $org->phone }}</td>
                <td class="p-3">
                    <a href="{{ route('organizers.edit', $org) }}" class="ml-2 text-yellow-600">Edit</a>
                    <form action="{{ route('organizers.destroy', $org) }}" method="POST" class="inline-block ml-2"
                          onsubmit="return confirm('Delete organizer?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $organizers->links() }}
    </div>
@endsection
