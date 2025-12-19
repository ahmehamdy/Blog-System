<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>

<body>
    <header>
        <nav>
            <div class="nav-left">
                <a href="{{ route('posts.index') }}">Home</a>
                @auth
                    <a href="{{ route('posts.create') }}">Create Post</a>
                    <a class="btn btn-denger" href="{{ route('posts.trashed') }}">Trash</a>
                @endauth
            </div>

            <div class="nav-right">
                @guest
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @else
                    <span>{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @endguest
            </div>
        </nav>
    </header>


    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2025 My Blog</p>
    </footer>
</body>

</html>
