<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex flex-col gap-3 px-4 py-4 sm:px-6 lg:max-w-6xl md:flex-row md:items-center md:justify-between">
        <div class="flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white">
                Training Institute
            </a>
        </div>

        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-gray-200 transition hover:bg-red-600 hover:text-white">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>
