<section class="bg-background py-12 md:py-12">
    <div class="container max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center">
            <!-- Image -->
            <div class="relative aspect-video overflow-hidden rounded-xl bg-muted shadow-lg order-2 md:order-1">
                <img
                    src="{{asset('images/balloon-safari-scaled.jpg')}}"
                    alt="Balloon Safari over Serengeti"
                    class="absolute inset-0 w-full h-full object-cover"
                >
            </div>
            
            <!-- Text Content -->
            <div class="space-y-6 order-1 md:order-2">
                <h2 class="text-3xl md:text-4xl font-bold tracking-tight text-foreground">
                    Discover Amazing Destinations
                </h2>
                <p class="text-lg text-muted-foreground leading-relaxed">
                    Experience the adventure of a lifetime with our curated travel experiences. 
                    From stunning landscapes to vibrant cultures, we bring you the best destinations 
                    that will leave you with unforgettable memories.
                    
                </p>
                <div class="w-full">
                    <!-- Three Column Image Grid -->
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <!-- Image 1 -->
                        <div class="group relative overflow-hidden rounded-lg bg-card text-card-foreground shadow-sm hover:shadow-md transition-all duration-300">
                            <div class="aspect-square overflow-hidden">
                                <img
                                    src="{{asset('images/wildlife-serengeti-national-park.jpg')}}"
                                    alt="Great Migration"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                >
                                <!-- Text Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4">
                                    <h3 class="text-white font-medium text-sm">Great Migration</h3>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Image 2 -->
                        <div class="group relative overflow-hidden rounded-lg bg-card text-card-foreground shadow-sm hover:shadow-md transition-all duration-300">
                            <div class="aspect-square overflow-hidden">
                                <img
                                    src="{{asset('images/Maasai-Cultural.jpeg')}}"
                                    alt="Big Five Safari"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                >
                                <!-- Text Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4">
                                    <h3 class="text-white font-medium text-sm">Big Five</h3>
                                   
                                </div>
                            </div>
                        </div>
                        
                        <!-- Image 3 -->
                        <div class="group relative overflow-hidden rounded-lg bg-card text-card-foreground shadow-sm hover:shadow-md transition-all duration-300">
                            <div class="aspect-square overflow-hidden">
                                <img
                                    src="{{asset('images/beaches.jpg')}}"
                                    alt="Zanzibar Beach Getaway"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                >
                                <!-- Text Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4">
                                    <h3 class="text-white font-medium text-sm">Hot Air Balloon</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
        </div>
    </div>
</section>