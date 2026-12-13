<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Training Institute')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">

    <nav class="bg-gray-900 text-white shadow-md">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4
                    flex flex-col gap-4 md:flex-row
                    md:items-center md:justify-between">

            <a href="/"
               class="text-xl font-bold tracking-wide">
                Training Institute
            </a>

            <div class="flex flex-col gap-2 md:flex-row md:items-center">

                @auth

                    <a href="{{ route('students.index') }}"
                       class="px-4 py-2 rounded-md transition
                       {{ request()->routeIs('students.*')
                           ? 'bg-blue-600 text-white'
                           : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        Students
                    </a>

                    <a href="{{ route('courses.index') }}"
                       class="px-4 py-2 rounded-md transition
                       {{ request()->routeIs('courses.*')
                           ? 'bg-blue-600 text-white'
                           : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                        Courses
                    </a>

                    <span class="px-4 py-2 text-gray-300">
                        {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="w-full md:w-auto bg-red-600
                                       hover:bg-red-700 text-white
                                       px-4 py-2 rounded-md
                                       cursor-pointer transition">
                            Logout
                        </button>
                    </form>

                @else

                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-md
                              hover:bg-gray-700 transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-md bg-blue-600
                              hover:bg-blue-700 transition">
                        Register
                    </a>

                @endauth

            </div>

        </div>

    </nav>

    <main class="flex-1 w-full max-w-7xl mx-auto
                 px-4 sm:px-6 lg:px-8 py-6">

        @if(session('success'))

            <div class="mb-4 rounded-lg border border-green-200
                        bg-green-50 px-4 py-3 text-green-800">

                {{ session('success') }}

            </div>

        @endif

        @yield('content')

    </main>

    <footer class="bg-white border-t border-gray-200
                   py-4 px-4 text-center text-sm text-gray-500">

        &copy; {{ date('Y') }} Training Institute.
        All rights reserved.

    </footer>

</body>
</html>