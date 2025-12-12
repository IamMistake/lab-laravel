<div>
    <label>Name and Surname</label><br>
    <input type="text" name="first_name" placeholder="First Name"
           value="{{ old('first_name', $organizer->first_name ?? '') }}">
    <input type="text" name="last_name" placeholder="Last Name"
           value="{{ old('last_name', $organizer->last_name ?? '') }}">
    @error('first_name') <small style="color: red;">{{ $message }}</small> @enderror
</div>

<div>
    <label>Email</label><br>
    <input type="email" name="email"
           value="{{ old('email', $organizer->email ?? '') }}">
    @error('email') <small style="color: red;">{{ $message }}</small> @enderror
</div>

<div>
    <label>Phone Number</label><br>
    <input type="text" name="phone"
           value="{{ old('phone', $organizer->phone ?? '') }}">
    @error('phone') <small style="color: red;">{{ $message }}</small> @enderror
</div>
