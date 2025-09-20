    <!-- Navigation -->
    <nav class="relative px-4 pb-5 lg:w-[89%] lg:mx-auto">
        <div class="max-w-7xl mx-auto px-0 sm:px-0 lg:px-0">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex-shrink-0" style="max-width:200px; max-height:200px">
                    <a   href="/" class="text-white text-xl">
                       <img src="{{ asset('images/star-safaris.png') }}" alt="crowned Wild Africa" class="logo-img w-20 h-auto pt-4"> 
                    </a>
                </div>

                <!-- Centered Desktop Navigation -->
                <div class="hidden lg:flex items-center justify-end flex-1 pt-5">
                    <div class="flex items-center space-x-1  rounded-full px-6 py-2 ">
                        <a  href="/" class="text-white hover:bg-white/10 {{ Request::is('/') ? 'bg-white/10' : '' }} px-3 py-[2px] rounded-full text-lg font-medium transition-colors ">Home</a>

                        <a href="{{ route('all-packages', ['category' => 'kilimanjaro']) }}" class="text-white {{ request('category') === 'kilimanjaro' ? 'bg-white/10' : 'hover:bg-white/10' }} px-4 py-2 rounded-full text-lg font-medium transition-colors">Cars</a>

                        <a href="{{ route('all-packages', ['category' => 'zanzibar']) }}" class="text-white {{ request('category') === 'zanzibar' ? 'bg-white/10' : 'hover:bg-white/10' }} px-4 py-2 rounded-full text-lg font-medium transition-colors">Services</a>

                        <a   href="{{ route('about') }}" class="text-white {{ Request::is('about*') ? 'bg-white/10' : 'hover:bg-white/10' }} px-4 py-2 rounded-full text-lg font-medium transition-colors">About</a>
                        <a  href="{{ route('contact') }}" class="text-white {{ Request::is('contact*') ? 'bg-white/10' : 'hover:bg-white/10' }} px-4 py-2 rounded-full text-lg font-medium transition-colors">Contact</a>
                    </div>
                </div>

                <!-- Call to Action -->
                <div class="navbar-right">
                    <div class="wrap flex items-center pt-5">
                        <div class="icon mr-2 rounded-full border border-white px-2 py-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="text">
                            <p class="text-white text-[14px] m-0">Need help?</p>
                            <h5 class="m-0"><a href="tel:+255658861101" class="text-white font-semibold text-lg hover:text-gray-200">+255 658 861 101</a></h5>
                        </div>
                    </div>
                </div>
                <!-- Mobile menu button -->
                <div class="lg:hidden">
                    <button type="button" class="text-white hover:text-gray-200 focus:outline-none" id="mobile-menu-button">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden lg:hidden bg-white shadow-lg rounded-lg mx-2 my-1" id="mobile-menu" style="text-align: left;">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a   href="/" class="block px-3 py-2 rounded-md text-base font-medium {{ Request::is('/') ? 'bg-gray-100 text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}">Home</a>
                
                <a href="{{ route('all-packages', ['category' => 'kilimanjaro']) }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request('category') === 'kilimanjaro' ? 'bg-gray-100 text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}">Cars</a>

                <a href="{{ route('all-packages', ['category' => 'zanzibar']) }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request('category') === 'zanzibar' ? 'bg-gray-100 text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}">Services</a>
                
                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ Request::is('about*') ? 'bg-gray-100 text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}">About</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ Request::is('contact*') ? 'bg-gray-100 text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}">Contact</a>
                
                <div class="flex justify-center px-3">
                    <a href="{{ route('book-now') }}" class="w-full bg-amber-600 text-white px-4 py-2 rounded-md text-base font-medium hover:bg-amber-700 mt-2 transition-colors text-center">
                        Enquiry Now
                    </a>
                </div>
            </div>
        </div>
    </nav>
