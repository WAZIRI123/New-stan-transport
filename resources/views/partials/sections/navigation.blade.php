    <!-- Navigation -->
    <nav class="relative z-40 bg-transparent px-2" style="width:100%;">
        <div class="max-w-7xl mx-auto pt-0 lg:pt-2">
            <!-- Single rounded container holding logo + links + CTA -->
            <div class="hidden lg:flex items-center justify-between rounded-full px-4 py-2 bg-white shadow-md">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="/">
                        <img src="{{ asset('images/Majestic_Tanzania_safari_logo.png') }}" alt="Majestic Tanzania Safaris" class="h-14 w-auto">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="flex items-center space-x-1">
                    <a href="/" class="text-gray-700 {{ Request::is('/') ? 'bg-orange-50 text-orange-600 font-semibold' : 'hover:bg-orange-50 hover:text-orange-600' }} px-4 py-2 rounded-full text-sm font-medium transition-colors">Home</a>

                    <!-- Package Dropdown -->
                    <div x-data="{ open: false }"
                        @mouseenter="if(window.innerWidth >= 768) open = true"
                        @mouseleave="if(window.innerWidth >= 768) open = false"
                        @click.away="if(window.innerWidth < 768) open = false"
                        class="relative">
                        <button
                            @click="if(window.innerWidth < 768) open = !open"
                            class="flex items-center text-gray-700 {{ request()->is('all-packages?category=short-safaris') || request()->is('all-packages?category=northern-safaris') || request()->is('all-packages?category=southern-safaris') ? 'bg-orange-50 text-orange-600 font-semibold' : 'hover:bg-orange-50 hover:text-orange-600' }} px-4 py-2 rounded-full text-sm font-medium transition-colors"
                            :aria-expanded="open">
                            Safaris
                            <svg class="w-4 h-4 ml-1" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Content -->
                        <div x-show="open"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1"
                            class="absolute left-0 mt-2 w-56 rounded-lg bg-white border border-gray-100 shadow-lg z-[999]"
                            @mouseenter="if(window.innerWidth >= 768) open = true"
                            @mouseleave="if(window.innerWidth >= 768) open = false"
                            style="display: none;">
                            <div class="p-2 space-y-1">
                                <a href="{{ route('all-packages', ['category' => 'northern-safaris']) }}" class="flex items-center px-4 py-2 text-sm hover:bg-orange-50 rounded-md transition-colors text-gray-700 {{ request('category') === 'northern-safaris' ? 'bg-orange-50 text-orange-600 font-semibold' : '' }}">
                                    Northern Safaris
                                </a>
                                <a href="{{ route('all-packages', ['category' => 'short-safaris']) }}" class="flex items-center px-4 py-2 text-sm hover:bg-orange-50 rounded-md transition-colors text-gray-700 {{ request('category') === 'short-safaris' ? 'bg-orange-50 text-orange-600 font-semibold' : '' }}">
                                     Short Safaris
                                </a>
                                <a href="{{ route('all-packages', ['category' => 'southern-safaris']) }}" class="flex items-center px-4 py-2 text-sm hover:bg-orange-50 rounded-md transition-colors text-gray-700 {{ request('category') === 'southern-safaris' ? 'bg-orange-50 text-orange-600 font-semibold' : '' }}">
                                   Southern Safaris
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('all-packages', ['category' => 'kilimanjaro']) }}" class="text-gray-700 {{ request('category') === 'kilimanjaro' ? 'bg-orange-50 text-orange-600 font-semibold' : 'hover:bg-orange-50 hover:text-orange-600' }} px-4 py-2 rounded-full text-sm font-medium transition-colors">Kilimanjaro</a>

                    <a href="{{ route('all-packages', ['category' => 'zanzibar']) }}" class="text-gray-700 {{ request('category') === 'zanzibar' ? 'bg-orange-50 text-orange-600 font-semibold' : 'hover:bg-orange-50 hover:text-orange-600' }} px-4 py-2 rounded-full text-sm font-medium transition-colors">Zanzibar</a>

                    <a href="{{ route('about') }}" class="text-gray-700 {{ Request::is('about*') ? 'bg-orange-50 text-orange-600 font-semibold' : 'hover:bg-orange-50 hover:text-orange-600' }} px-4 py-2 rounded-full text-sm font-medium transition-colors">About</a>
                    <a href="{{ route('blog.index') }}" class="text-gray-700 {{ Request::is('blog*') ? 'bg-orange-50 text-orange-600 font-semibold' : 'hover:bg-orange-50 hover:text-orange-600' }} px-4 py-2 rounded-full text-sm font-medium transition-colors">Blog</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 {{ Request::is('contact*') ? 'bg-orange-50 text-orange-600 font-semibold' : 'hover:bg-orange-50 hover:text-orange-600' }} px-4 py-2 rounded-full text-sm font-medium transition-colors">Contact</a>
                </div>

                <!-- Enquiry Button -->
                <a href="{{ route('contact') }}" class="bg-gradient-to-r from-amber-500 to-orange-600 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:from-amber-600 hover:to-orange-700 transition-all shadow-lg">
                    Enquiry Now
                </a>
            </div>

            <!-- Mobile: logo + hamburger in white rounded container -->
            <div class="flex lg:hidden items-center justify-between rounded-full px-4 py-2 bg-white shadow-md mt-4">
                <div class="flex-shrink-0">
                    <a href="/">
                        <img src="{{ asset('images/Majestic_Tanzania_safari_logo.png') }}" alt="Majestic Tanzania Safaris" class="h-12 w-auto">
                    </a>
                </div>
                <button type="button" class="text-gray-700 hover:text-orange-600 focus:outline-none" id="mobile-menu-button">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden lg:hidden bg-white shadow-lg rounded-lg mx-2 my-1" id="mobile-menu" style="text-align: left;">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="/" class="block px-3 py-2 rounded-md text-base font-medium {{ Request::is('/') ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-orange-50' }}">Home</a>

                <!-- Safaris Mobile Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-orange-50 {{ in_array(request('category'), ['northern-safaris', 'short-safaris', 'southern-safaris']) ? 'bg-orange-50 text-orange-600' : '' }}">
                        <span>Safaris</span>
                        <svg class="w-4 h-4 ml-1 transition-transform duration-200" :class="{'transform rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="pl-4 space-y-1">
                        <a href="{{ route('all-packages', ['category' => 'northern-safaris']) }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-orange-50 hover:text-orange-600 rounded-md {{ request('category') === 'northern-safaris' ? 'bg-orange-50 text-orange-600 font-semibold' : '' }}">
                            Northern Safaris
                        </a>
                        <a href="{{ route('all-packages', ['category' => 'short-safaris']) }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-orange-50 hover:text-orange-600 rounded-md {{ request('category') === 'short-safaris' ? 'bg-orange-50 text-orange-600 font-semibold' : '' }}">
                            Short Safaris
                        </a>
                        <a href="{{ route('all-packages', ['category' => 'southern-safaris']) }}" class="block px-3 py-2 text-sm text-gray-600 hover:bg-orange-50 hover:text-orange-600 rounded-md {{ request('category') === 'southern-safaris' ? 'bg-orange-50 text-orange-600 font-semibold' : '' }}">
                            Southern Safaris
                        </a>
                    </div>
                </div>

                <a href="{{ route('all-packages', ['category' => 'kilimanjaro']) }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request('category') === 'kilimanjaro' ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-orange-50' }}">Kilimanjaro</a>

                <a href="{{ route('all-packages', ['category' => 'zanzibar']) }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request('category') === 'zanzibar' ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-orange-50' }}">Zanzibar</a>

                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ Request::is('about*') ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-orange-50' }}">About Us</a>
                <a href="{{ route('blog.index') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ Request::is('blog*') ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-orange-50' }}">Blog</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ Request::is('contact*') ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-orange-50' }}">Contact</a>

                <div class="flex justify-center px-3">
                    <a href="{{ route('book-now') }}" class="w-full bg-gradient-to-r from-amber-500 to-orange-600 text-white px-4 py-2 rounded-md text-base font-medium hover:from-amber-600 hover:to-orange-700 mt-2 transition-all text-center">
                        Enquiry Now
                    </a>
                </div>
            </div>
        </div>
    </nav>
