<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-green-600" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    {{-- 1. Links for Guests and Regular Users ONLY --}}
                    @if(!Auth::check() || !Auth::user()->is_admin)
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            {{ __('Home') }}
                        </x-nav-link>
                        <x-nav-link :href="route('library.index')" :active="request()->routeIs('library.index')">
                            {{ __('Plant Library') }}
                        </x-nav-link>
                    @endif

                    {{-- 2. Links for Authenticated Users --}}
                    @auth
                        @if(Auth::user()->is_admin)
                            {{-- Admin Dashboard --}}
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-amber-600 font-bold">
                                {{ __('Dashboard') }}
                            </x-nav-link>

                            {{-- Plant Management Group --}}
                            <x-nav-link :href="route('admin.plants.index')" :active="request()->routeIs('admin.plants.index')">
                                {{ __('View All Plants') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.plants.create')" :active="request()->routeIs('admin.plants.create')">
                                {{ __('Add New Plant') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.index')">
                                {{ __('Manage Categories') }}
                            </x-nav-link>

                            {{-- System Group --}}
                            <x-nav-link :href="route('admin.logs')" :active="request()->routeIs('admin.logs')" class="text-gray-400">
                                {{ __('System Logs') }}
                            </x-nav-link>
                        @else
                            {{-- Regular User Links --}}
                            <x-nav-link :href="route('plant.identify')" :active="request()->routeIs('plant.identify')">
                                {{ __('AI Identify') }}
                            </x-nav-link>
                            <x-nav-link :href="route('plant.history')" :active="request()->routeIs('plant.history')">
                                {{ __('My History') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    @if(Auth::user()->is_admin)
                        <span class="me-3 px-2 py-1 bg-amber-100 text-amber-700 text-[10px] font-black uppercase rounded-md border border-amber-200">Admin</span>
                    @endif
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-green-600 hover:text-green-700">Log in</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-green-600 text-white text-sm font-bold rounded-lg hover:bg-green-700">Register</a>
                    </div>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @if(!Auth::check() || !Auth::user()->is_admin)
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">Home</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('library.index')" :active="request()->routeIs('library.index')">Plant Library</x-responsive-nav-link>
            @endif

            @auth
                @if(Auth::user()->is_admin)
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.plants.index')" :active="request()->routeIs('admin.plants.index')">View All Plants</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.plants.create')" :active="request()->routeIs('admin.plants.create')">Add New Plant</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.index')">Manage Categories</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.logs')" :active="request()->routeIs('admin.logs')">System Logs</x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('plant.identify')" :active="request()->routeIs('plant.identify')">AI Identify</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('plant.history')" :active="request()->routeIs('plant.history')">My History</x-responsive-nav-link>
                @endif
            @endauth
        </div>
    </div>
</nav>
