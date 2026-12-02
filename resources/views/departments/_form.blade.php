<div>
    <label for="name">Department name</label>
    <input id="name" name="name" type="text" value="{{ old('name', $department?->name) }}" required>
</div>
<button type="submit">{{ $submitLabel }}</button>
