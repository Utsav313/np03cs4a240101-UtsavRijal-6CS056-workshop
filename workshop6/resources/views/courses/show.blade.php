@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Course Details
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            View training course information.
        </p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">

        <div class="p-6 border-b border-gray-200">

            <h2 class="text-xl font-semibold text-gray-900">
                {{ $course->name }}
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Course ID: {{ $course->id }}
            </p>

        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Course Name
                </p>

                <p class="mt-1 text-gray-900">
                    {{ $course->name }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Duration
                </p>

                <p class="mt-1 text-gray-900">
                    {{ $course->duration }} weeks
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Course Fee
                </p>

                <p class="mt-1 text-gray-900 font-semibold">
                    NPR {{ number_format($course->fee, 2) }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500 mb-2">
                    Difficulty
                </p>

                @php
                    $difficultyClass = match($course->difficulty) {
                        'Easy' => 'bg-green-100 text-green-700',
                        'Medium' => 'bg-amber-100 text-amber-700',
                        'Hard' => 'bg-red-100 text-red-700',
                        default => 'bg-gray-100 text-gray-700',
                    };
                @endphp

                <span class="inline-flex rounded-full px-3 py-1
                             text-xs font-medium {{ $difficultyClass }}">

                    {{ $course->difficulty }}

                </span>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500 mb-2">
                    Status
                </p>

                @if($course->is_active)

                    <span class="inline-flex rounded-full
                                 bg-green-100 text-green-700
                                 px-3 py-1 text-xs font-medium">
                        Active
                    </span>

                @else

                    <span class="inline-flex rounded-full
                                 bg-gray-100 text-gray-600
                                 px-3 py-1 text-xs font-medium">
                        Inactive
                    </span>

                @endif
            </div>

            <div class="sm:col-span-2">

                <p class="text-sm font-medium text-gray-500">
                    Description
                </p>

                <p class="mt-2 text-gray-900 leading-relaxed
                          whitespace-pre-wrap break-words">{{ $course->description }}</p>

            </div>

        </div>

        <div class="flex flex-wrap gap-3 p-6 border-t border-gray-200">

            <a href="{{ route('courses.index') }}"
               class="rounded-lg border border-gray-300
                      px-4 py-2 text-sm font-medium
                      text-gray-700 hover:bg-gray-100 transition">
                Back
            </a>

            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-lg bg-amber-500 hover:bg-amber-600
                      px-4 py-2 text-sm font-medium
                      text-white transition">
                Edit
            </a>

            <form action="{{ route('courses.destroy', $course) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this course?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="rounded-lg bg-red-600 hover:bg-red-700
                               px-4 py-2 text-sm font-medium
                               text-white cursor-pointer transition">
                    Delete
                </button>

            </form>

        </div>

    </div>

</div>

@endsection