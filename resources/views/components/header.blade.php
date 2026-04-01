<header class="bg-black text-white p-4" x-data =" { open: false }" >
            <div class="container mx-auto flex justify-between items-center">
                <h1 class="text-3xl font-semibold">
                    <a href="{{ url('/') }}">3turha</a>
                </h1>
                <nav class="hidden md:flex items-center space-x-4">
                    <x-nav-link url="/" :active="request()->is('/')">Home</x-nav-link>
                    <x-nav-link url="/perfumes" :active="request()->is('perfumes')">All Perfumes</x-nav-link>
                    @auth
                    <x-nav-link url="/bookmarks" :active="request()->is('bookmarks')">Wishlist</x-nav-link>
                    <x-nav-link url="/dashboard" :active="request()->is('dashboard')" icon="gauge">Dashboard</x-nav-link>
                    <x-logout-button/>
                    <x-button-link url="/perfumes/create" icon="edit" >Add Perfume</x-button-link>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('dashboard') }}">
                            @if (Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}"
                                class="w-10 h-10 rounded-full">
                            @else
                                <img src="{{ asset('storage/avatars/default-avatar.png') }}" alt="{{ Auth::user()->name }}"
                                class="w-10 h-10 rounded-full">
                            @endif
                        </a>
                    </div>
                    @else
                    <x-nav-link url="/login" :active="request()->is('login')">Login</x-nav-link>
                    <x-nav-link url="/register" :active="request()->is('register')">Register</x-nav-link>
                    @endauth
                </nav>
                <button id="hamburger" @click="open = !open" class="text-white md:hidden flex items-center">
                    <i class="fa fa-bars text-2xl"></i>
                </button>
            </div>
            <!-- Mobile Menu -->
            <nav x-show="open" @click.away="open = false" id="mobile-menu" class="   bg-gray-900 text-white mt-5 pb-4 space-y-2">
                <x-nav-link url="/" :active="request()->is('/')" :mobile="true">Home</x-nav-link>
                <x-nav-link url="/perfumes" :active="request()->is('perfumes')" :mobile="true">All Perfumes</x-nav-link>
                @auth
                <x-nav-link url="/bookmarks" :active="request()->is('bookmarks')" :mobile="true">Wishlist</x-nav-link>
                <x-nav-link url="/dashboard" :active="request()->is('dashboard')" icon="gauge" :mobile="true">Dashboard</x-nav-link>
                <x-logout-button />
                <x-button-link url="/perfumes/create" icon="edit" :block="true">Add Perfume</x-button-link>
                @else
                <x-nav-link url="/login" :active="request()->is('login')" :mobile="true">Login</x-nav-link>
                <x-nav-link url="/register" :active="request()->is('register')" :mobile="true">Register</x-nav-link>
                @endauth

            </nav>
        </header>
