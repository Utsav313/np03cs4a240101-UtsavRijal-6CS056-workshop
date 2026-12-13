@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="flex items-center justify-center py-8 sm:py-12">

    <div class="w-full max-w-md bg-white border border-gray-200
                rounded-xl shadow-sm p-6 sm:p-8">

        <div class="text-center mb-6">

            <h1 class="text-2xl font-bold text-gray-900">
                Create Account
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Register with Training Institute
            </p>

        </div>

        @if ($errors->any())

            <div class="mb-4 rounded-lg border border-red-200
                        bg-red-50 p-3 text-sm text-red-700">

                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>

        @endif

        <form method="POST"
              action="{{ route('register') }}"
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
                       placeholder="Enter your full name"
                       class="w-full rounded-md border border-gray-300
                              bg-white px-4 py-3 text-sm
                              focus:border-blue-500 focus:ring-2
                              focus:ring-blue-200 focus:outline-none"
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
                       placeholder="Enter your email"
                       class="w-full rounded-md border border-gray-300
                              bg-white px-4 py-3 text-sm
                              focus:border-blue-500 focus:ring-2
                              focus:ring-blue-200 focus:outline-none"
                       required>
            </div>

            <div>
                <label for="password"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       minlength="8"
                       placeholder="Enter your password"
                       class="w-full rounded-md border border-gray-300
                              bg-white px-4 py-3 text-sm
                              focus:border-blue-500 focus:ring-2
                              focus:ring-blue-200 focus:outline-none"
                       required>

                <p class="mt-1 text-xs text-gray-500">
                    Password must contain at least 8 characters.
                </p>
            </div>

            <div>
                <label for="password_confirmation"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Confirm Password
                </label>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       placeholder="Confirm your password"
                       class="w-full rounded-md border border-gray-300
                              bg-white px-4 py-3 text-sm
                              focus:border-blue-500 focus:ring-2
                              focus:ring-blue-200 focus:outline-none"
                       required>
            </div>

            <button type="submit"
                    class="w-full rounded-md bg-blue-600
                           px-4 py-3 font-medium text-white
                           hover:bg-blue-700 cursor-pointer
                           transition-colors">
                Register
            </button>

        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Already have an account?

            <a href="{{ route('login') }}"
               class="font-medium text-blue-600 hover:underline">
                Login
            </a>
        </p>

    </div>

</div>

@endsection