<nav class="bg-emerald-400 text-white sticky top-0 z-50 shadow-md">
    <div class="container py-3 flex justify-between items-center mx-auto px-4">
        <div class="flex items-center gap-10">
            <a href={{ route('home') }}
                class="border-2 border-white px-4 py-1 leading-tight tracking-widest font-bold text-xl cursor-pointer">
                TRAVEL
            </a>
            <ul class="hidden lg:flex gap-6 font-medium">
                <li class="hover:text-emerald-100 cursor-pointer transition">
                    <a href={{ route('home') }}>Home</a>
                </li>
                <li class="hover:text-emerald-100 cursor-pointer transition">
                    About Us
                </li>
                <li class="hover:text-emerald-100 cursor-pointer transition">
                    Bookings
                </li>
            </ul>
        </div>

        @if (Route::has('login'))
            <div class="flex items-center gap-4">
                @auth
                    <!-- Profile -->
                    <div class="relative group">
                        <button id="profile-btn"
                            class="flex items-center gap-2 bg-emerald-500/50 p-1 pr-4 rounded-full hover:bg-emerald-500 transition border border-emerald-300">
                            <img src="https://i.pravatar.cc/150?u=user123" alt="Avatar"
                                class="w-8 h-8 rounded-full border border-white" />
                            <span class="text-sm font-semibold hidden sm:inline">Alex Doe</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>

                        <div
                            class="absolute right-0 mt-0.5 w-48 bg-white rounded-xl shadow-xl border border-slate-100 hidden group-hover:block overflow-hidden animate-in fade-in zoom-in duration-200">
                            <a href="#"
                                class="block px-4 py-3 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 transition">My
                                Profile</a>
                            <a href="#"
                                class="block px-4 py-3 text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 transition border-b">Settings</a>

                            <a :href="route('logout')"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="block px-4 py-3 text-sm text-red-500 hover:bg-red-50 transition">Logout</a>
                            <form id="logout-form" action={{ route('logout') }} method="POST" class="hidden">
                                @csrf
                            </form>
                        </div>
                    </div>

                    <button id="menu-btn" class="block lg:hidden focus:outline-none">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16m-7 6h7">
                            </path>
                        </svg>
                    </button>
                @else
                    <!-- Login Register -->
                    <div id="auth-buttons" class="hidden md:flex items-center gap-2">
                        <a href={{ route('login') }} class="px-4 py-2 hover:text-emerald-100 font-semibold transition">
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href={{ route('register') }}
                                class="bg-white text-emerald-500 px-5 py-2 rounded-full font-bold shadow-md hover:bg-emerald-50 transition">
                                Register
                            </a>
                        @endif
                    </div>
                @endauth
            </div>
        @endif

    </div>
</nav>
