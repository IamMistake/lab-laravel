<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Events & Organizers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="bg-gray-100 text-gray-900">
<nav class="bg-white p-4 shadow">
    <div class="container mx-auto">
        <a href="{{ route('events.index') }}" class="font-bold mr-4">Events</a>
        <a href="{{ route('organizers.index') }}" class="font-bold">Organizers</a>
    </div>
</nav>

<div class="container mx-auto py-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
