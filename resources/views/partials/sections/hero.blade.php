<!-- Hero Section with Navigation -->
<header class="relative h-screen w-full overflow-hidden">

    <!-- Background Image / Video -->
    <div class="absolute inset-0 z-0">
        <img
            id="hero-fallback"
            src="{{ asset('images/image-used/hero-main-image.jpg') }}"
            alt="Safari Adventure"
            class="w-full h-full object-cover"
        >
        <video
            id="hero-video"
            class="hidden w-full h-full object-cover"
            autoplay
            loop
            muted
            playsinline
            oncanplay="this.classList.remove('hidden'); document.getElementById('hero-fallback').classList.add('hidden');"
        >
            <source src="{{ asset('images/image-used/TANZANIA _ Travel Video _ Stock Footages.mp4') }}" type="video/mp4">
        </video>
        <!-- Gradient overlay: dark top for nav readability, warm tint at bottom -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/70"></div>
    </div>

    <!-- Navigation -->
    <div class="relative z-20 px-4 sm:px-6 lg:px-8">
        @include('partials.sections.navigation')
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 flex flex-col items-center justify-center h-[calc(100vh-5rem)] px-4 sm:px-6 lg:px-8 text-center">

        <!-- Subtle top accent line -->
        <span class="block w-16 h-1 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full mb-8"></span>

        <!-- Tagline -->
        <p class="uppercase tracking-[0.25em] text-amber-300 text-sm font-semibold mb-4">Adventure Awaits in the Wild</p>

        <!-- Heading -->
        <h1 class="text-4xl sm:text-5xl md:text-7xl font-extrabold text-white leading-tight mb-6 max-w-4xl">
            Explore Tanzania's
            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-400 to-red-500">Magnificent Wildlife</span>
        </h1>

        
        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('book-now') }}"
               class="inline-flex items-center justify-center bg-gradient-to-r from-amber-500 to-orange-600 text-white px-8 py-3.5 rounded-full font-semibold text-sm hover:from-amber-600 hover:to-orange-700 transition-all shadow-lg hover:shadow-amber-500/30 hover:-translate-y-0.5">
                Book Your Safari
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
            <a href="{{ route('all-packages') }}"
               class="inline-flex items-center justify-center bg-white/10 backdrop-blur-sm border border-white/30 text-white px-8 py-3.5 rounded-full font-semibold text-sm hover:bg-white/20 transition-all hover:-translate-y-0.5">
                Explore Tours
            </a>
        </div>
        </div>
</header>

<!-- About Us Section -->
<section class="relative py-6 lg:py-6 bg-white overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-center justify-between gap-12">
        <!-- Image Section -->
        <div class="relative w-full lg:w-1/2 flex justify-center lg:justify-start">
            <div class="relative w-[300px] h-[300px] sm:w-[400px] sm:h-[400px] lg:w-[500px] lg:h-[500px] rounded-full overflow-hidden bg-gray-100 shadow-xl">
                <img src="{{ asset('images/image-used/chui.PNG') }}" alt="About Us" class="absolute inset-0 w-full h-full object-cover object-center transform scale-105">
            </div>
        </div>

        <!-- Content Section -->
        <div class="w-full lg:w-1/2 text-center lg:text-left">
            <p class="text-orange-600 font-semibold text-sm uppercase tracking-widest mb-2">About Us</p>
            <h2 class="text-4xl lg:text-5xl font-extrabold text-gray-900 leading-tight mb-6">
                Unveil Prime
                <span class="block">Destinations With Us</span>
            </h2>
            <p class="text-gray-600 text-lg leading-relaxed mb-8">
                Experience the thrill of African safaris with our expert guides and luxurious accommodations. We create unforgettable journeys through Tanzania's most spectacular landscapes, from the Serengeti plains to Mount Kilimanjaro's summit.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-10">
                <div class="p-6 bg-gray-50 rounded-lg shadow-sm">
                    <p class="text-3xl font-bold text-orange-500 mb-1">1K</p>
                    <p class="text-gray-500 text-sm">Satisfied Clients</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-lg shadow-sm">
                    <p class="text-3xl font-bold text-orange-500 mb-1">5+</p>
                    <p class="text-gray-500 text-sm">Years Experience</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-lg shadow-sm">
                    <p class="text-3xl font-bold text-orange-500 mb-1">30+</p>
                    <p class="text-gray-500 text-sm">Tour Packages</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Best Services We Offer Section -->
<section class="relative py-6 lg:py-6 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-header">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Best Services We Offer</h2>
            @include('partials.divider')
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1: Exciting Journeys -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 flex items-center justify-center mb-6 mx-auto">
                    <img src="{{ asset('images/service-icon1.png') }}" alt="Exciting Journeys" class="w-8 h-8">
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Exciting Journeys</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Discover thrilling adventures across Tanzania's most breathtaking landscapes, from Serengeti plains to Kilimanjaro peaks.
                </p>
            </div>

            <!-- Service 2: Expert Guides -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 flex items-center justify-center mb-6 mx-auto">
                    <img src="{{ asset('images/service-icon2.png') }}" alt="Expert Guides" class="w-8 h-8">
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Expert Guides</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Our experienced local guides share deep knowledge of wildlife, culture, and hidden gems of Tanzania.
                </p>
            </div>

            <!-- Service 3: Personalized Packages -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 flex items-center justify-center mb-6 mx-auto">
                    <img src="{{ asset('images/service-icon3.png') }}" alt="Personalized Packages" class="w-8 h-8">
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Personalized Packages</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Custom-designed safari experiences tailored to your preferences, timeline, and budget for unforgettable memories.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Popular Packages Section -->
<section class="relative py-16 lg:pt-10 lg:py-24 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-header">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Popular Destinations</h2>
            @include('partials.divider')
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Package 1 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="relative h-48 bg-gray-200">
                    <img src="{{ asset('images/safari1.PNG') }}" alt="Package 1" class="w-full h-full object-cover">
                </div>
                <div class="p-6 pt-12">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 text-center">Serengeti Safari</h3>
                    <p class="text-gray-600 mb-4 text-center">3 days / 2 nights</p>
                    <div class="flex items-center justify-center">
                        <a href="/all-packages?category=northern-safaris" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition-colors cursor-pointer">
                            Read More
                        </a>
                    </div>
                </div>
            </div>

            <!-- Package 2 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="relative h-48 bg-gray-200">
                    <img src="{{ asset('images/packages/marangu-6-days2-768x512.jpg') }}" alt="Package 2" class="w-full h-full object-cover">
                </div>
                <div class="p-6 pt-12 ">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 text-center">Kilimanjaro Climb</h3>
                    <p class="text-gray-600 mb-4 text-center">7 days / 6 nights</p>
                    <div class="flex items-center justify-center">
                        <a href="/all-packages?category=kilimanjaro" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition-colors cursor-pointer">
                            Read More
                        </a>
                    </div>
                </div>
            </div>

            <!-- Package 3 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <div class="relative h-48 bg-gray-200">
                    <img src="{{ asset('images/packages/zanzibar02.jpg') }}" alt="Package 3" class="w-full h-full object-cover">
                </div>
                <div class="p-6 pt-12">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 text-center">Zanzibar Beach</h3>
                    <p class="text-gray-600 mb-4 text-center">5 days / 4 nights</p>
                    <div class="flex items-center justify-center">
                        <a href="/all-packages?category=zanzibar" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition-colors cursor-pointer">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="relative py-16 lg:pt-12 lg:py-24 bg-gray-50 overflow-hidden">
    <!-- Background Image Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/safari.jpeg') }}" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-header">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Why Choose Us</h2>
            @include('partials.divider')
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 flex items-center justify-center mb-6 mx-auto rounded-full" style="background-color: #fff7ed;">
                    <i class="fa-solid fa-tag" style="font-size: 1.5rem; color: #ea580c;"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Best Price Guarantee</h3>
                <p class="text-gray-600 mb-6 text-center">
                    We offer competitive pricing with no hidden fees, ensuring you get the best value for your safari adventure.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 flex items-center justify-center mb-6 mx-auto rounded-full" style="background-color: #fff7ed;">
                    <i class="fa-solid fa-binoculars" style="font-size: 1.5rem; color: #ea580c;"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Expert Local Guides</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Our experienced local guides provide authentic insights and ensure your safety throughout your journey.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white rounded-lg shadow-lg p-8 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 flex items-center justify-center mb-6 mx-auto rounded-full" style="background-color: #fff7ed;">
                    <i class="fa-solid fa-headset" style="font-size: 1.5rem; color: #ea580c;"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">24/7 Support</h3>
                <p class="text-gray-600 mb-6 text-center">
                    Round-the-clock customer service to assist you at every step of your travel planning and journey.
                </p>
            </div>
        </div>
    </div>
</section>
<style>
/* Destinations Section Styles */
.destinations-section {
    padding: 2rem 0;
    background-color: #f9f9f9;
}
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}
.section-header {
    text-align: center;
    margin-bottom: 3rem;
}
.section-title {
    font-size: 2.5rem;
    color: #1a472a;
    margin-bottom: 1rem;
    font-weight: 700;
}
.section-subtitle {
    color: #666;
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto;
}
.destinations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}
.destination-card {
    background: transparent;
    border-radius: 10px;
    min-height: 80%;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
}
.destination-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}
.card-image {
    position: relative;
    height: 420px;
    overflow: hidden;
    border-radius: 10px;
}
.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.destination-card:hover .card-image img {
    transform: scale(1.05);
}
.card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.3) 50%, rgba(0, 0, 0, 0.1) 100%);
    color: #fff;
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    box-sizing: border-box;
}
.price-tag {
    background: #e67e22;
    color: #fff;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
    margin: 0;
    backdrop-filter: blur(5px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}
.duration {
    background: rgba(0, 0, 0, 0.4);
    backdrop-filter: blur(5px);
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 0.8rem;
    text-align: center;
    margin: 0;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.2);
    flex-shrink: 0;
    margin-left: 0.5rem;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}
/* Removed card-content styles as they're no longer needed */
/* Removed destination-name styles as they're now in the overlay */
.destination-link {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}
.destination-link:hover {
    color: #e67e22;
}
.location {
    display: flex;
    align-items: center;
    color: #e67e22;
    font-size: 0.9rem;
    margin-bottom: 1rem;
}
.location i {
    margin-right: 5px;
}
.description {
    color: #666;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}
.explore-btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #1a472a;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 500;
    transition: background-color 0.3s ease;
}
.explore-btn:hover {
    background-color: #2d5a3f;
}
.view-all-container {
    text-align: center;
    margin-top: 2rem;
}
.view-all-btn {
    display: inline-block;
    padding: 12px 30px;
    background-color: #e67e22;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid #e67e22;
}
.view-all-btn:hover {
    background-color: transparent;
    color: #e67e22;
}
/* Responsive Styles */
@media (max-width: 992px) {
    .destinations-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 768px) {
    .destinations-grid {
        grid-template-columns: 1fr;
    }
    
    .section-title {
        font-size: 2rem;
    }
}
</style>
<!-- Mobile Menu Toggle Script -->
