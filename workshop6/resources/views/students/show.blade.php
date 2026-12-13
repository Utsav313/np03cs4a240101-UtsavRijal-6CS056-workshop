@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Student Details
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            View registered student information.
        </p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">

        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">
                {{ $student->name }}
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Student ID: {{ $student->id }}
            </p>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Full Name
                </p>
                <p class="mt-1 text-gray-900">
                    {{ $student->name }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Email
                </p>
                <p class="mt-1 text-gray-900 break-all">
                    {{ $student->email }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Phone
                </p>
                <p class="mt-1 text-gray-900">
                    {{ $student->phone }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Date of Birth
                </p>
                <p class="mt-1 text-gray-900">
                    {{ \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm font-medium text-gray-500">
                    Address
                </p>
                <p class="mt-1 text-gray-900">
                    {{ $student->address }}
                </p>
            </div>

        </div>

        <div class="flex flex-wrap gap-3 p-6 border-t border-gray-200">

            <a href="{{ route('students.index') }}"
               class="rounded-lg border border-gray-300
                      px-4 py-2 text-sm font-medium
                      text-gray-700 hover:bg-gray-100">
                Back
            </a>

            <a href="{{ route('students.edit', $student) }}"
               class="rounded-lg bg-amber-500 hover:bg-amber-600
                      px-4 py-2 text-sm font-medium text-white">
                Edit
            </a>

            <form action="{{ route('students.destroy', $student) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this student?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="rounded-lg bg-red-600 hover:bg-red-700
                               px-4 py-2 text-sm font-medium
                               text-white cursor-pointer">
                    Delete
                </button>

            </form>

        </div>

    </div>

</div>

@endsection