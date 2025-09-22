@extends('layouts.app')
@section('content')
    <!-- Hero Section with Page Title -->
    @include('partials.sections.page-hero', [
        'image' => asset('images/image-used/car11.jpg'),
        'title' => 'Our Services',
        'subtitle' => 'We offer the following services:'
    ])
     
@include('partials.sections.service1')
@include('partials.sections.service2')
@include('partials.sections.service3')
@include('partials.sections.service4')

@endsection
