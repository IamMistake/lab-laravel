<div class="mb-3">
    <label>Event Name</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $event->name ?? '') }}">
    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label>Short Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $event->description ?? '') }}</textarea>
    @error('description') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label>Event Type</label>
    <input type="text" name="type" class="form-control"
           value="{{ old('type', $event->type ?? '') }}">
    @error('type') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label>Date</label>
    <input type="date" name="date" class="form-control"
           value="{{ old('date', isset($event) ? $event->date->format('Y-m-d') : '') }}">
    @error('date') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label>Organizer</label>
    <select name="organizer_id" class="form-control">
        <option value="">-- Select Organizer --</option>
        @foreach($organizers as $org)
            <option value="{{ $org->id }}"
                {{ old('organizer_id', $event->organizer_id ?? '') == $org->id ? 'selected' : '' }}>
                {{ $org->first_name }} {{ $org->last_name }}
            </option>
        @endforeach
    </select>
    @error('organizer_id') <small class="text-danger">{{ $message }}</small> @enderror
</div>
