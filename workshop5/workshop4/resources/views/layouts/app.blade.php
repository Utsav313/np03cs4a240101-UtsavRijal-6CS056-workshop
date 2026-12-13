<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Training Institute</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="/">
            Training Institute
        </a>

        <div class="navbar-nav ms-auto">

            @auth
                <a class="nav-link" href="{{ route('students.index') }}">
                    Students
                </a>

                <a class="nav-link" href="{{ route('courses.index') }}">
                    Courses
                </a>

                <span class="nav-link text-white">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-danger ms-2">
                        Logout
                    </button>
                </form>

            @else
                <a class="nav-link" href="{{ route('login') }}">
                    Login
                </a>

                <a class="nav-link" href="{{ route('register') }}">
                    Register
                </a>
            @endauth

        </div>
    </div>
</nav>

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>