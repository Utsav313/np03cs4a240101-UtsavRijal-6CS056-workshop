@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Course</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('courses.update', $course) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Course Name</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name', $course->name) }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description"
                  class="form-control"
                  rows="4"
                  required>{{ old('description', $course->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Duration (Weeks)</label>
        <input type="number"
               name="duration"
               class="form-control"
               value="{{ old('duration', $course->duration) }}"
               min="1"
               max="104"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Fee</label>
        <input type="number"
               name="fee"
               class="form-control"
               value="{{ old('fee', $course->fee) }}"
               min="0"
               max="999999.99"
               step="0.01"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Difficulty</label>

        <select name="difficulty"
                class="form-select"
                required>

            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}"
                    @selected(old('difficulty', $course->difficulty) === $level)>
                    {{ $level }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="form-check mb-3">
        <input type="hidden" name="is_active" value="0">

        <input type="checkbox"
               name="is_active"
               value="1"
               id="is_active"
               class="form-check-input"
               @checked(old('is_active', $course->is_active))>

        <label class="form-check-label" for="is_active">
            Active Course
        </label>
    </div>

    <button type="submit" class="btn btn-success">
        Update Course
    </button>

    <a href="{{ route('courses.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection