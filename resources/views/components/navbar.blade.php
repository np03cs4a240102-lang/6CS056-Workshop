<nav>
    @guest
        <a href="{{ url('/register') }}">Register</a>
        <a href="{{ url('/login') }}">Login</a>
    @endguest

    @auth
        <a href="{{ url('/courses') }}">Courses</a>
        <a href="{{ url('/students') }}">Students</a>

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @endauth
</nav>