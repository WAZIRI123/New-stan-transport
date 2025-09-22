@extends('layouts.app')
@section('content')
    <!-- Hero Section with Page Title -->
    @include('partials.sections.page-hero', [
        'image' => asset('images/image-used/cars.png'),
        'title' => 'Our Cars',
        'subtitle' => 'We offer the following cars:'
    ])
    
   @include('partials.sections.section-after-hero')
    
@endsection