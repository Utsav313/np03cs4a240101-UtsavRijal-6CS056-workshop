@extends('layouts.app')

@section('content')

<h2 class="mb-4">Add Course</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('courses.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label class="form-label">Course Name</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name') }}"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description"
                  class="form-control"
                  rows="4"
                  required>{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Duration (Weeks)</label>
        <input type="number"
               name="duration"
               class="form-control"
               value="{{ old('duration') }}"
               min="1"
               max="104"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Fee</label>
        <input type="number"
               name="fee"
               class="form-control"
               value="{{ old('fee') }}"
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

            <option value="">Select Difficulty</option>

            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}"
                    @selected(old('difficulty') === $level)>
                    {{ $level }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox"
               name="is_active"
               value="1"
               id="is_active"
               class="form-check-input"
               @checked(old('is_active', 1))>

        <label class="form-check-label" for="is_active">
            Active Course
        </label>
    </div>

    <button type="submit" class="btn btn-success">
        Save Course
    </button>

    <a href="{{ route('courses.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection