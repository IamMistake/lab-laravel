<div>
    <label>Event Name</label><br>
    <input type="text" name="name" value="{{ old('name', $event->name ?? '') }}">
    @error('name') <small style="color: red;">{{ $message }}</small> @enderror
</div>

<div>
    <label>Short Description</label><br>
    <textarea name="description" rows="3">{{ old('description', $event->description ?? '') }}</textarea>
    @error('description') <small style="color: red;">{{ $message }}</small> @enderror
</div>

<div>
    <label>Event Type</label><br>
    <input type="text" name="type" value="{{ old('type', $event->type ?? '') }}">
    @error('type') <small style="color: red;">{{ $message }}</small> @enderror
</div>

<div>
    <label>Date</label><br>
    <input type="date" name="date" value="{{ old('date', isset($event) ? $event->date->format('Y-m-d') : '') }}">
    @error('date') <small style="color: red;">{{ $message }}</small> @enderror
</div>

<div>
    <label>Organizer</label><br>
    <select name="organizer_id">
        <option value="">-- Select Organizer --</option>
        @foreach($organizers as $org)
            <option value="{{ $org->id }}"
                {{ old('organizer_id', $event->organizer_id ?? '') == $org->id ? 'selected' : '' }}>
                {{ $org->first_name }} {{ $org->last_name }}
            </option>
        @endforeach
    </select>
    @error('organizer_id') <small style="color: red;">{{ $message }}</small> @enderror
</div>
