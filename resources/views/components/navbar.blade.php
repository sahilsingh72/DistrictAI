<header class="h-14 bg-indigo-50 border-b flex items-center justify-between px-6 shrink-0">

    <div class="flex items-center gap-3">
        {{-- Mobile Toggle --}}
        <button @click="if (window.innerWidth < 1024) { sidebarOpen = true
        } else {
            collapsed = !collapsed
        }" class="text-xl text-gray-700">
            ☰
        </button>

        <h1 class="font-semibold text-gray-800">AI District Training Program </h1>
    </div>

    <div x-data="{ open: false }" class="relative flex items-center gap-3">
        <span class="text-gray-600">
            {{ Auth::user()->name ?? 'Admin' }}
        </span>
        <img  @click="open = !open" @click.outside="open = false" src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Admin' }}" class="w-8 h-8 rounded-full cursor-pointer ring-2 ring-transparent hover:ring-indigo-300 transition">
        <div
            x-show="open"
            x-transition
            class="absolute right-0 top-12 w-44 bg-white border border-gray-200 rounded-md shadow-lg z-50"
        >
            <a href="{{ route('profile.edit') }}"
            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                    Log Out
                </button>
            </form>
        </div>

    </div>

</header>
