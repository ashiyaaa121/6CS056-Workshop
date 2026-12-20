
<nav class="bg-gray-900 text-white px-4 py-4">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4">

        <a href="{{ url('/') }}"
           class="text-xl font-bold">
            Training Institute
        </a>

        <div class="flex flex-col md:flex-row items-center gap-3">

            @guest
                <a href="{{ url('/register') }}"
                   class="px-4 py-2 rounded hover:bg-gray-700">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded hover:bg-gray-700">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                    Courses
                </a>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2 rounded hover:bg-red-700 bg-red-600 text-white cursor-pointer">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
