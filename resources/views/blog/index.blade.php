@extends('layouts.app')

@section('content')
    <!-- Hero Section with Page Title -->
    @include('partials.sections.page-hero', [
        'image' => asset('images/image-used/safari.webp'),
        'title' => 'Our Blog',
        'subtitle' => 'Discover the latest stories, tips, and updates from our team.'
    ])

    <!-- Blog Posts Section -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-3">
                @forelse($posts as $post)
                    <article class="flex flex-col rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        @if($post->featured_image)
                            <div class="h-48 overflow-hidden">
                                <img class="w-full h-full object-cover transition-transform duration-500 hover:scale-110" 
                                     src="{{ asset('storage/' . $post->featured_image) }}" 
                                     alt="{{ $post->title }}">
                            </div>
                        @endif
                        <div class="p-6 bg-white flex-1 flex flex-col">
                            <div class="flex-1">
                                <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-amber-700 bg-amber-100 rounded-full">
                                    {{ $post->published_at->format('M d, Y') }}
                                </span>
                                <a href="{{ route('blog.show', $post) }}" class="block mt-3">
                                    <h3 class="text-xl font-bold text-gray-900 leading-tight">{{ $post->title }}</h3>
                                    <p class="mt-2 text-gray-600">{{ $post->excerpt }}</p>
                                </a>
                            </div>
                            <div class="mt-6 pt-6 border-t border-gray-100">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500">By {{ $post->author->name }}</span>
                                    <a href="{{ route('blog.show', $post) }}" class="inline-flex items-center text-sm font-medium text-amber-600 hover:text-amber-800">
                                        Read more
                                        <svg class="ml-1 w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 text-lg">No blog posts found. Check back later for updates!</p>
                    </div>
                @endforelse
            </div>

            @if($posts->hasPages())
                <div class="mt-12 border-t border-gray-200 pt-8">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
