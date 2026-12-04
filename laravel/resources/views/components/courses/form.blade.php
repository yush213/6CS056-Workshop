@props(['course'])

@if ($errors->any())
    <div class="error-list">
        <strong>Please fix the following errors:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<x-form-input
    name="name"
    label="Name"
    :value="$course->name"
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
/>

<x-form-input
    name="duration"
    label="Duration (in weeks)"
    type="number"
    min="1"
    :value="$course->duration"
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    step="0.01"
    min="0"
    :value="$course->fee"
/>

<div class="form-group">
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty">
        <option value="">Select Difficulty</option>
        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option
                value="{{ $level }}"
                {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}
            >
                {{ $level }}
            </option>
        @endforeach
    </select>
    @error('difficulty')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <input type="hidden" name="is_active" value="0">
    <label for="is_active" class="checkbox-label">
        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            {{ old('is_active', $course->is_active) ? 'checked' : '' }}
        >
        Is Active
    </label>
    @error('is_active')
        <div class="error">{{ $message }}</div>
    @enderror
</div>
