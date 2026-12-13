@extends('layouts.app')

@section('title', 'Add Student')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Add Student
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Register a new student in Training Institute.
        </p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200
                shadow-sm p-6 sm:p-8">

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200
                        bg-red-50 p-4 text-sm text-red-700">

                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <form action="{{ route('students.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            <div>
                <label for="name"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Full Name
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter student name"
                       maxlength="255"
                       class="w-full rounded-lg border border-gray-300
                              px-4 py-3 text-sm focus:outline-none
                              focus:ring-2 focus:ring-blue-200
                              focus:border-blue-500"
                       required>
            </div>

            <div>
                <label for="email"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Enter email address"
                       maxlength="255"
                       class="w-full rounded-lg border border-gray-300
                              px-4 py-3 text-sm focus:outline-none
                              focus:ring-2 focus:ring-blue-200
                              focus:border-blue-500"
                       required>
            </div>

            <div>
                <label for="phone"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Phone Number
                </label>

                <input type="tel"
                       id="phone"
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="Enter phone number"
                       maxlength="20"
                       class="w-full rounded-lg border border-gray-300
                              px-4 py-3 text-sm focus:outline-none
                              focus:ring-2 focus:ring-blue-200
                              focus:border-blue-500"
                       required>
            </div>

            <div>
                <label for="address"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Address
                </label>

                <textarea id="address"
                          name="address"
                          rows="3"
                          maxlength="500"
                          placeholder="Enter student address"
                          class="w-full rounded-lg border border-gray-300
                                 px-4 py-3 text-sm focus:outline-none
                                 focus:ring-2 focus:ring-blue-200
                                 focus:border-blue-500"
                          required>{{ old('address') }}</textarea>
            </div>

            <div>
                <label for="date_of_birth"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Date of Birth
                </label>

                <input type="date"
                       id="date_of_birth"
                       name="date_of_birth"
                       value="{{ old('date_of_birth') }}"
                       max="{{ now()->subDay()->toDateString() }}"
                       class="w-full rounded-lg border border-gray-300
                              px-4 py-3 text-sm focus:outline-none
                              focus:ring-2 focus:ring-blue-200
                              focus:border-blue-500"
                       required>
            </div>

            <div class="flex flex-wrap gap-3 pt-5
                        border-t border-gray-200">

                <button type="submit"
                        class="rounded-lg bg-blue-600 hover:bg-blue-700
                               px-5 py-2.5 text-sm font-medium
                               text-white cursor-pointer transition">
                    Add Student
                </button>

                <a href="{{ route('students.index') }}"
                   class="rounded-lg border border-gray-300
                          px-5 py-2.5 text-sm font-medium
                          text-gray-700 hover:bg-gray-100 transition">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection