<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>

    <div>
        @guest
        <a href="{{ route('login') }}"
            class="{{ request()->routeIs('login') ? 'active' : '' }}">
            Log In
        </a>
        <a href="{{ route('register') }}"
            class="{{ request()->routeIs('register') ? 'active' : '' }}">
            Sign Up
        </a>
        @endguest
        @auth
        <a href="{{ route('courses.index') }}"
            class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
            Courses
        </a>
        <a href="{{ route('students.index') }}"
            class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
            Students
        </a>

        <form action="{{ route('logout') }}" method="POST">
            <button>Log Out</button>
        </form>
        @endauth
    </div>
</nav>