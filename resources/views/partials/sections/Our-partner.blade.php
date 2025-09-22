<!-- Partner Logos -->
<div class="py-16 ">
    <div class="text-center mb-3">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Partners</h2>
        @include('partials.divider')
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-2 gap-6 items-center justify-items-center px-4 max-w-sm mx-auto lg:mx-auto">
        <!-- Partner 1 -->
        <a href="https://kingahomes.com/" target="_blank" class="block p-4 bg-white rounded-lg shadow-md hover:shadow-lg transition-all border border-gray-100 w-full max-w-[100px] h-24 flex items-center justify-center">
            <img src="{{ asset('images/image-used/KINGA_HOMES_LOGO.PNG') }}" alt="Partner 1" class="w-auto opacity-100 transition-opacity" />
        </a>
        
        <!-- Partner 2 -->
        <a href="https://stansafaris.com/" target="_blank" class="block p-4 bg-white rounded-lg shadow-md hover:shadow-lg transition-all border border-gray-100 w-full max-w-[100px] h-24 flex items-center justify-center">
            <img src="{{ asset('images/image-used/stansafris1.png') }}" alt="Partner 3" class="w-auto opacity-100 transition-opacity" />
        </a>
        
    </div>
</div>
