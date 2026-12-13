@extends('layouts.app')

@section('content')

<h2 class="mb-4">Course Details</h2>

<div class="card">
    <div class="card-body">

        <h3>{{ $course->name }}</h3>

        <hr>

        <p>
            <strong>Course ID:</strong>
            {{ $course->id }}
        </p>

        <p>
            <strong>Description:</strong>
            {{ $course->description }}
        </p>

        <p>
            <strong>Duration:</strong>
            {{ $course->duration }} weeks
        </p>

        <p>
            <strong>Fee:</strong>
            {{ number_format($course->fee, 2) }}
        </p>

        <p>
            <strong>Difficulty:</strong>
            {{ $course->difficulty }}
        </p>

        <p>
            <strong>Status:</strong>

            @if ($course->is_active)
                <span class="badge bg-success">
                    Active
                </span>
            @else
                <span class="badge bg-secondary">
                    Inactive
                </span>
            @endif
        </p>

        <hr>

        @can('manage-course', $course)
            <a href="{{ route('courses.edit', $course) }}"
               class="btn btn-warning">
                Edit Course
            </a>

            <form action="{{ route('courses.destroy', $course) }}"
                  method="POST"
                  class="d-inline"
                  onsubmit="return confirm('Delete this course?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    Delete Course
                </button>

            </form>
        @endcan

        <a href="{{ route('courses.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </div>
</div>

@endsection