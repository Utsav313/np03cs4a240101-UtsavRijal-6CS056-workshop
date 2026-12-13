@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Add Course
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Create a new training course.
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

        <form action="{{ route('courses.store') }}"
              method="POST"
              class="space-y-5">

            @csrf

            <div>
                <label for="name"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Course Name
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter course name"
                       maxlength="255"
                       class="w-full rounded-lg border border-gray-300
                              px-4 py-3 text-sm focus:outline-none
                              focus:ring-2 focus:ring-blue-200
                              focus:border-blue-500"
                       required>
            </div>

            <div>
                <label for="description"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>

                <textarea id="description"
                          name="description"
                          rows="4"
                          placeholder="Enter course description"
                          class="w-full rounded-lg border border-gray-300
                                 px-4 py-3 text-sm focus:outline-none
                                 focus:ring-2 focus:ring-blue-200
                                 focus:border-blue-500"
                          required>{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                <div>
                    <label for="duration"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Duration (Weeks)
                    </label>

                    <input type="number"
                           id="duration"
                           name="duration"
                           value="{{ old('duration') }}"
                           placeholder="Enter duration"
                           min="1"
                           max="104"
                           class="w-full rounded-lg border border-gray-300
                                  px-4 py-3 text-sm focus:outline-none
                                  focus:ring-2 focus:ring-blue-200
                                  focus:border-blue-500"
                           required>
                </div>

                <div>
                    <label for="fee"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Course Fee (NPR)
                    </label>

                    <input type="number"
                           id="fee"
                           name="fee"
                           value="{{ old('fee') }}"
                           placeholder="Enter course fee"
                           min="0"
                           max="999999.99"
                           step="0.01"
                           class="w-full rounded-lg border border-gray-300
                                  px-4 py-3 text-sm focus:outline-none
                                  focus:ring-2 focus:ring-blue-200
                                  focus:border-blue-500"
                           required>
                </div>

            </div>

            <div>
                <label for="difficulty"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Difficulty
                </label>

                <select id="difficulty"
                        name="difficulty"
                        class="w-full rounded-lg border border-gray-300
                               bg-white px-4 py-3 text-sm
                               focus:outline-none focus:ring-2
                               focus:ring-blue-200 focus:border-blue-500"
                        required>

                    <option value="">Select difficulty</option>

                    <option value="Easy"
                        @selected(old('difficulty') === 'Easy')>
                        Easy
                    </option>

                    <option value="Medium"
                        @selected(old('difficulty') === 'Medium')>
                        Medium
                    </option>

                    <option value="Hard"
                        @selected(old('difficulty') === 'Hard')>
                        Hard
                    </option>

                </select>
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">

                <div class="flex items-center gap-3">

                    <input type="hidden" name="is_active" value="0">

                    <input type="checkbox"
                           id="is_active"
                           name="is_active"
                           value="1"
                           @checked(old('is_active', 1))
                           class="h-4 w-4 accent-blue-600 cursor-pointer">

                    <label for="is_active"
                           class="text-sm font-medium text-gray-700">
                        Active Course
                    </label>

                </div>

                <p class="mt-2 text-xs text-gray-500">
                    Uncheck this option to mark the course as inactive.
                </p>

            </div>

            <div class="flex flex-wrap gap-3 pt-5
                        border-t border-gray-200">

                <button type="submit"
                        class="rounded-lg bg-blue-600 hover:bg-blue-700
                               px-5 py-2.5 text-sm font-medium
                               text-white cursor-pointer transition">
                    Add Course
                </button>

                <a href="{{ route('courses.index') }}"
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