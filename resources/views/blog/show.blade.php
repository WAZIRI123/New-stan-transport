@extends('layouts.app')

@section('content')
    <!-- Hero Section with Page Title -->
    @include('partials.sections.page-hero', [
        'image' => $post->featured_image ? asset('storage/' . $post->featured_image) : asset('images/image-used/safari.webp'),
        'title' => $post->title,
        'subtitle' => $post->excerpt
    ])

    <!-- Blog Post Content -->
    <div class="bg-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center px-3 py-1 text-sm font-medium text-amber-700 bg-amber-100 rounded-full">
                                {{ $post->published_at->format('F d, Y') }}
                                <span class="mx-2">•</span>
                                {{ $post->getReadingTime() }}
                            </span>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        By <span class="font-medium text-gray-900">{{ $post->author->name }}</span>
                    </div>
                </div>

                <article class="prose prose-lg max-w-none">
                    {!! $post->content !!}
                </article>

            <div class="mt-12 border-t border-gray-200 pt-8">
                <div class="flex items-center">
                    <div class="ml-4">
                        <h3 class="text-lg font-medium text-gray-900">About the author</h3>
                        <p class="text-base text-gray-500">{{ $post->author->name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</article>

@if($recentPosts->count() > 0)
    <div class="bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Recent Posts</h2>
            <div class="grid gap-8 lg:grid-cols-3">
                @foreach($recentPosts as $recentPost)
                    <article class="flex flex-col shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        @if($recentPost->featured_image)
                            <div class="flex-shrink-0">
                                <img class="h-48 w-full object-cover" src="{{ asset('storage/' . $recentPost->featured_image) }}" alt="{{ $recentPost->title }}">
                            </div>
                        @endif
                        <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-indigo-600">
                                    {{ $recentPost->published_at->format('M d, Y') }}
                                </p>
                                <a href="{{ route('blog.show', $recentPost) }}" class="block mt-2">
                                    <h3 class="text-xl font-semibold text-gray-900">{{ $recentPost->title }}</h3>
                                </a>
                            </div>
                            <div class="mt-6 flex items-center">
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-500">
                                        {{ $recentPost->getReadingTime() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endsection
