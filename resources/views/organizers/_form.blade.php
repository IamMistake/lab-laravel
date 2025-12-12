<div class="mb-3">
    <label>Name and Surname</label>
    <input type="text" name="first_name"
           value="{{ old('first_name', $organizer->first_name ?? '') }}">
    <input type="text" name="last_name"
           value="{{ old('last_name', $organizer->last_name ?? '') }}">
    @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control"
           value="{{ old('email', $organizer->email ?? '') }}">
    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label>Phone Number</label>
    <input type="text" name="phone" class="form-control"
           value="{{ old('phone', $organizer->phone ?? '') }}">
    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
</div>
