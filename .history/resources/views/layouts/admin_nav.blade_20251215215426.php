



<div class="antialiased bg-gradient-to-br from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800">
    <!-- Enhanced Top Navigation -->
    <nav class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 border-b border-blue-700/30 px-4 py-3 dark:from-gray-800 dark:to-gray-900 dark:border-gray-700/50 fixed left-0 right-0 top-0 z-40 backdrop-blur-sm bg-opacity-95">
        <div class="flex flex-wrap justify-between items-center">
            <div class="flex justify-start items-center">
                <!-- Enhanced Hamburger Menu -->
                <button
                    data-drawer-target="drawer-navigation"
                    data-drawer-toggle="drawer-navigation"
                    aria-controls="drawer-navigation"
                    class="p-2 mr-3 text-white/80 rounded-xl cursor-pointer md:hidden hover:text-white hover:bg-white/10 focus:bg-white/10 focus:ring-2 focus:ring-white/20 transition-all duration-200"
                >
                    <svg
                        aria-hidden="true"
                        class="w-6 h-6"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                            clip-rule="evenodd"
                        ></path>
                    </svg>
                    <svg
                        aria-hidden="true"
                        class="hidden w-6 h-6"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"
                        ></path>
                    </svg>
                    <span class="sr-only">Toggle sidebar</span>
                </button>
                
                <!-- Enhanced Logo -->
                <a href="{{ route('admin.analytics.dashboard') }}" class="flex items-center justify-between mr-4 group">
                    <div class="bg-white/10 p-2 rounded-xl mr-3 group-hover:bg-white/20 transition-all duration-200">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7v10c0 5.55 3.84 10.74 10 12 6.16-1.26 10-6.45 10-12V7l-10-5z"/>
                        </svg>
                    </div>
                    <span class="self-center text-2xl font-bold whitespace-nowrap text-white bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent">ServicePro Admin</span>
                </a>
                
                <!-- Enhanced Search -->
                <form action="#" method="GET" class="hidden md:block md:pl-2">
                    <label for="topbar-search" class="sr-only">Search</label>
                    <div class="relative md:w-80">
                        <div class="flex absolute inset-y-0 left-0 items-center pl-4 pointer-events-none">
                            <svg class="w-5 h-5 text-white/70" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"></path>
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="email"
                            id="topbar-search"
                            class="bg-white/10 border border-white/20 text-white placeholder-white/70 text-sm rounded-xl focus:ring-2 focus:ring-white/30 focus:border-white/40 block w-full pl-12 pr-4 py-2.5 transition-all duration-200 backdrop-blur-sm"
                            placeholder="Search appointments, workers, reports..."
                        />
                    </div>
                </form>
            </div>
            
            <!-- Enhanced Right Section -->
            <div class="flex items-center lg:order-2 space-x-2">
                <!-- Mobile Search Toggle -->
                <button
                    type="button"
                    data-drawer-toggle="drawer-navigation"
                    aria-controls="drawer-navigation"
                    class="p-2 mr-1 text-white/80 rounded-xl hover:text-white hover:bg-white/10 focus:bg-white/10 focus:ring-2 focus:ring-white/20 transition-all duration-200 md:hidden"
                >
                    <span class="sr-only">Toggle search</span>
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"></path>
                    </svg>
                </button>
                
                <!-- Enhanced Notifications -->
                <button
                    type="button"
                    data-dropdown-toggle="notification-dropdown"
                    class="relative p-2 mr-1 text-white/80 rounded-xl hover:text-white hover:bg-white/10 focus:bg-white/10 focus:ring-2 focus:ring-white/20 transition-all duration-200"
                >
                    <span class="sr-only">View notifications</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                    </svg>
                    <!-- Notification Badge -->
                    <div class="absolute -top-1 -right-1 w-4 h-4 bg-gradient-to-r from-red-500 to-pink-500 rounded-full flex items-center justify-center">
                        <span class="text-xs font-bold text-white">3</span>
                    </div>
                </button>
                

                <!-- Enhanced Apps -->
                <button
                    type="button"
                    data-dropdown-toggle="apps-dropdown"
                    class="p-2 text-white/80 rounded-xl hover:text-white hover:bg-white/10 focus:bg-white/10 focus:ring-2 focus:ring-white/20 transition-all duration-200"
                >
                    <span class="sr-only">View notifications</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                </button>

                <!-- Theme Toggle -->
                <div class="flex items-center">
                    <input
                        type="checkbox"
                        id="admin-theme-toggle"
                        class="hidden"
                    />
                    <label for="admin-theme-toggle" class="relative inline-flex items-center cursor-pointer">
                        <div class="w-11 h-6 bg-white/20 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all duration-300 peer-checked:bg-gradient-to-r peer-checked:from-purple-600 peer-checked:to-blue-700">
                            <!-- Sun Icon -->
                            <svg class="absolute top-1 left-1 w-4 h-4 text-white transition-all duration-300 sun" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
                            </svg>
                            <!-- Moon Icon -->
                            <svg class="absolute top-1 right-1 w-4 h-4 text-white transition-all duration-300 moon hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                            </svg>
                        </div>
                    </label>
                </div>
                
                <!-- Enhanced User Menu -->
                <button
                    type="button"
                    class="flex mx-3 text-sm bg-white/10 rounded-xl focus:ring-2 focus:ring-white/20 md:mr-0 hover:bg-white/20 transition-all duration-200 group"
                    id="user-menu-button"
                    aria-expanded="false"
                    data-dropdown-toggle="dropdown"
                >
                    <span class="sr-only">Open user menu</span>
                    <div class="relative">
                        <img class="w-10 h-10 rounded-xl border-2 border-white/20 group-hover:border-white/40 transition-all duration-200" src="https://flowbite.s3.amazonaws.com/blocks/marketing-ui/avatars/michael-gough.png" alt="user photo"/>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-400 border-2 border-white rounded-full"></div>
                    </div>
                </button>
                
                <!-- Dropdown menu -->
                <div class="hidden z-50 my-4 w-56 text-base list-none bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl border border-gray-200/50 dark:bg-gray-700/95 dark:border-gray-600/50" id="dropdown">
                    <div class="py-4 px-5 border-b border-gray-200/50 dark:border-gray-600/50">
                        <div class="flex items-center space-x-3">
                            <img class="w-12 h-12 rounded-xl border-2 border-gray-200 dark:border-gray-600" src="https://flowbite.s3.amazonaws.com/blocks/marketing-ui/avatars/michael-gough.png" alt="user photo"/>
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                                <div class="flex items-center mt-1">
                                    <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                                    <span class="text-xs text-green-600 dark:text-green-400">Online</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <ul class="py-2" aria-labelledby="dropdown">
                        <li>
                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 rounded-xl mx-2">
                                <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                {{ __('Profile') }}
                            </x-dropdown-link>
                        </li>
                        <li>
                            <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 rounded-xl mx-2">
                                <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                                </svg>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 rounded-xl mx-2">
                                <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
                                </svg>
                                Settings
                            </a>
                        </li>
                    </ul>
                    <div class="py-2 border-t border-gray-200/50 dark:border-gray-600/50">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20 rounded-xl mx-2">
                                <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" clip-rule="evenodd"></path>
                                </svg>
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>


    <!-- Enhanced Sidebar -->
    <aside class="fixed top-0 left-0 z-30 w-72 h-screen pt-20 transition-transform -translate-x-full bg-white/95 backdrop-blur-sm border-r border-gray-200/50 md:translate-x-0 dark:bg-gray-800/95 dark:border-gray-700/50 shadow-2xl" aria-label="Sidenav" id="drawer-navigation">
        <div class="overflow-y-auto py-6 px-4 h-full">
            <!-- Mobile Search -->
            <form action="#" method="GET" class="md:hidden mb-6">
                <label for="sidebar-search" class="sr-only">Search</label>
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"></path>
                        </svg>
                    </div>
                    <input type="text" name="search" id="sidebar-search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-4 py-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search..."/>
                </div>
            </form>

            <!-- Navigation Menu -->
            <ul class="space-y-2">

                <li>
                    <a href="{{ route('admin.analytics.dashboard') }}" class="flex items-center p-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.analytics.dashboard') ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-500/25' : 'text-white hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700' }}">
                        <div class="flex-shrink-0 w-8 h-8 {{ request()->routeIs('admin.analytics.dashboard') ? 'bg-white/20' : 'bg-blue-100 group-hover:bg-blue-200 dark:bg-gray-700 dark:group-hover:bg-gray-600' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-200">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.analytics.dashboard') ? 'text-white' : 'text-blue-600 dark:text-blue-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span>Analytics Dashboard</span>
                            <p class="text-xs opacity-70 mt-0.5">Real-time insights</p>
                        </div>
                        <div class="w-2 h-2 rounded-full {{ request()->routeIs('admin.analytics.dashboard') ? 'bg-white' : 'bg-blue-500 opacity-0 group-hover:opacity-100' }} transition-all duration-200"></div>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.analytics.workers') }}" class="flex items-center p-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.analytics.workers') ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg shadow-green-500/25' : 'text-white hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700' }}">
                        <div class="flex-shrink-0 w-8 h-8 {{ request()->routeIs('admin.analytics.workers') ? 'bg-white/20' : 'bg-green-100 group-hover:bg-green-200 dark:bg-gray-700 dark:group-hover:bg-gray-600' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-200">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.analytics.workers') ? 'text-white' : 'text-green-600 dark:text-green-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span>Worker Progress</span>
                            <p class="text-xs opacity-70 mt-0.5">Track performance</p>
                        </div>
                        <div class="w-2 h-2 rounded-full {{ request()->routeIs('admin.analytics.workers') ? 'bg-white' : 'bg-green-500 opacity-0 group-hover:opacity-100' }} transition-all duration-200"></div>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.workers.index') }}" class="flex items-center p-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.workers.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow-lg shadow-purple-500/25' : 'text-white hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700' }}">
                        <div class="flex-shrink-0 w-8 h-8 {{ request()->routeIs('admin.workers.*') ? 'bg-white/20' : 'bg-purple-100 group-hover:bg-purple-200 dark:bg-gray-700 dark:group-hover:bg-gray-600' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-200">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.workers.*') ? 'text-white' : 'text-purple-600 dark:text-purple-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span>Manage Workers</span>
                            <p class="text-xs opacity-70 mt-0.5">Add & edit staff</p>
                        </div>
                        <div class="w-2 h-2 rounded-full {{ request()->routeIs('admin.workers.*') ? 'bg-white' : 'bg-purple-500 opacity-0 group-hover:opacity-100' }} transition-all duration-200"></div>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.appointments.index') }}" class="flex items-center p-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.appointments.*') ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-500/25' : 'text-white hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700' }}">
                        <div class="flex-shrink-0 w-8 h-8 {{ request()->routeIs('admin.appointments.*') ? 'bg-white/20' : 'bg-orange-100 group-hover:bg-orange-200 dark:bg-gray-700 dark:group-hover:bg-gray-600' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-200">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.appointments.*') ? 'text-white' : 'text-orange-600 dark:text-orange-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span>Appointments</span>
                            <p class="text-xs opacity-70 mt-0.5">Manage bookings</p>
                        </div>
                        <div class="flex items-center space-x-1">
                            <div class="w-2 h-2 rounded-full {{ request()->routeIs('admin.appointments.*') ? 'bg-white' : 'bg-orange-500 opacity-0 group-hover:opacity-100' }} transition-all duration-200"></div>
                            <span class="text-xs px-2 py-1 bg-orange-500 text-white rounded-full {{ request()->routeIs('admin.appointments.*') ? 'bg-white/20' : '' }}">{{ \App\Models\Appointment::where('status', 'pending')->count() }}</span>
                        </div>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center p-3 text-sm font-medium rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.reports.*') ? 'bg-gradient-to-r from-teal-500 to-teal-600 text-white shadow-lg shadow-teal-500/25' : 'text-white hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700' }}">
                        <div class="flex-shrink-0 w-8 h-8 {{ request()->routeIs('admin.reports.*') ? 'bg-white/20' : 'bg-teal-100 group-hover:bg-teal-200 dark:bg-gray-700 dark:group-hover:bg-gray-600' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-200">
                            <svg class="w-4 h-4 {{ request()->routeIs('admin.reports.*') ? 'text-white' : 'text-teal-600 dark:text-teal-400' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <span>Service Reports</span>
                            <p class="text-xs opacity-70 mt-0.5">View feedback</p>
                        </div>
                        <div class="w-2 h-2 rounded-full {{ request()->routeIs('admin.reports.*') ? 'bg-white' : 'bg-teal-500 opacity-0 group-hover:opacity-100' }} transition-all duration-200"></div>
                    </a>
                </li>
            </ul>

            <!-- Quick Stats Section -->
            <div class="mt-8 p-4 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-600 rounded-2xl border border-blue-100 dark:border-gray-600">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Quick Stats</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-600 dark:text-gray-400">Active Workers</span>
                        <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">{{ \App\Models\User::where('role', 'worker')->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-600 dark:text-gray-400">Today's Appointments</span>
                        <span class="text-sm font-semibold text-green-600 dark:text-green-400">{{ \App\Models\Appointment::whereDate('created_at', today())->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-600 dark:text-gray-400">Pending Jobs</span>
                        <span class="text-sm font-semibold text-orange-600 dark:text-orange-400">{{ \App\Models\Appointment::where('status', 'pending')->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="mt-6 p-4 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-600 rounded-2xl border border-green-100 dark:border-gray-600">
                <div class="flex items-center mb-2">
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse mr-2"></div>
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">System Status</h3>
                </div>
                <p class="text-xs text-gray-600 dark:text-gray-400">All systems operational</p>
                <div class="mt-2 bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                    <div class="bg-gradient-to-r from-green-400 to-emerald-500 h-1.5 rounded-full w-full"></div>
                </div>
            </div>
        </div>
    </aside>
</div>

<style>
/* Custom animations */
@keyframes slideInLeft {
    from {
        transform: translateX(-100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes fadeInUp {
    from {
        transform: translateY(20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.nav-item {
    animation: slideInLeft 0.3s ease-out;
}

.nav-item:nth-child(2) { animation-delay: 0.1s; }
.nav-item:nth-child(3) { animation-delay: 0.2s; }
.nav-item:nth-child(4) { animation-delay: 0.3s; }
.nav-item:nth-child(5) { animation-delay: 0.4s; }

/* Enhanced hover effects */
.nav-item:hover {
    transform: translateX(4px);
}

/* Gradient text effect */
.gradient-text {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Backdrop blur support */
.backdrop-blur-sm {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

/* Custom scrollbar */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: transparent;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: rgba(156, 163, 175, 0.3);
    border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: rgba(156, 163, 175, 0.5);
}
</style>
