<x-layouts.app>
    <div class="relative flex min-h-screen flex-col">
        <div class="flex-1">
            @include('partials.sections.hero')
            
            @php
            $packages = \App\Models\Package::where('is_featured', true)
                ->where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->take(3)
                ->get();
            @endphp
             @include('partials.sections.about-section')
            @include('partials.sections.section-after-hero')
            @include('partials.sections.why')
            @include('partials.sections.perfect-for')
            @include('partials.sections.Our-partner')
        

   

</x-layouts.app>
