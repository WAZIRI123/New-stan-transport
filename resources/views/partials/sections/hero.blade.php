<!-- Hero Section with Navigation -->
<header class="relative h-screen w-full overflow-hidden">

    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <!-- Fallback image that shows first -->
        <img 
            id="hero-fallback"
            src="{{ asset('images/image-used/car1.png') }}" 
            alt="Safari Adventure" 
            class="w-full h-full object-cover"
        >
        <!-- Hero Image -->
      
        <div class="absolute inset-0 bg-black/60 backdrop-blur-xsm"></div>
    </div>
    <div class="">
    @include('partials.sections.navigation')
    </div>
    
    <!-- Hero Content -->
    <div class="relative z-10 flex flex-col lg:items-start items-center justify-center h-[calc(100vh-5rem)] px-4 sm:px-12 lg:px-24 text-left lg:pb-[4rem]">
        <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 max-w-sm">
            Rental Car
        </h1>
        <p class="text-xl text-gray-200 mb-8 max-w-sm">
        Starting from  $45 /Day
        </p>
        <div class="flex sm:flex-row gap-4">
            <a href="{{ route('book-now') }}" class="inline-block bg-white text-gray-900 px-8 py-3 rounded-full font-medium hover:bg-gray-100 transition-colors text-sm text-center">
                Rent Now
            </a>
            <a href="{{ route('all-packages') }}" class="inline-block bg-transparent border-2 border-white text-white px-8 py-3 rounded-full font-medium hover:bg-white/10 transition-colors outline-double outline-1 outline-gray-300 text-sm text-center">
                View Details
            </a>
        </div>
    </div>
</header>

<!-- Mobile Menu Toggle Script -->
