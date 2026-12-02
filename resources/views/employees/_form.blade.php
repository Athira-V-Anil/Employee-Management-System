<div>
    <label for="name">Name</label>
    <input id="name" name="name" type="text" value="{{ old('name', $employee?->name) }}" required>
</div>
<div>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email', $employee?->email) }}" required>
</div>
<div>
    <label for="phone">Phone number</label>
    <input id="phone" name="phone" type="tel" value="{{ old('phone', $employee?->phone) }}" required>
</div>
<div>
    <label for="dob">Date of birth</label>
    <input id="dob" name="dob" type="date" value="{{ old('dob', $employee?->dob?->format('Y-m-d')) }}" required>
</div>
<div>
    <label for="gender">Gender</label>
    <select id="gender" name="gender" required>
        <option value="">Select gender</option>
        @foreach (['Female', 'Male', 'Other'] as $gender)
            <option value="{{ $gender }}" @selected(old('gender', $employee?->gender) === $gender)>{{ $gender }}</option>
        @endforeach
    </select>
</div>
<div>
    <label for="address">Address</label>
    <textarea id="address" name="address" required>{{ old('address', $employee?->address) }}</textarea>
</div>
<div>
    <label for="department_id">Department</label>
    <select id="department_id" name="department_id" required>
        <option value="">Select department</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" @selected((string) old('department_id', $employee?->department_id) === (string) $department->id)>
                {{ $department->name }}
            </option>
        @endforeach
    </select>
</div>
<div>
    <label for="profile_photo">Profile photo</label>
    <input id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png,image/webp">
    <p>Optional. JPG, PNG or WebP, up to 2 MB.</p>
    @if ($employee?->profile_photo)
        <img src="{{ asset('storage/'.$employee->profile_photo) }}" alt="Profile photo for {{ $employee->name }}" width="100">
    @endif
</div>
<button type="submit">{{ $submitLabel }}</button>
