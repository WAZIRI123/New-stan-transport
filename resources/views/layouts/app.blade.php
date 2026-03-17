<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Majestic Tanzania Safaris') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Majestic_Tanzania_safari_logo.png') }}">

   <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Scripts -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
    <style>
       :root {
        --background: 0 0% 100%;
        --foreground: 24 10% 10%;
        --card: 0 0% 100%;
        --card-foreground: 24 10% 10%;
        --popover: 0 0% 100%;
        --popover-foreground: 24 10% 10%;
        --primary: 30 90% 50%;
        --primary-foreground: 0 0% 100%;
        --secondary: 36 100% 50%;
        --secondary-foreground: 24 10% 10%;
        --muted: 35 30% 94%;
        --muted-foreground: 24 10% 40%;
        --accent: 12 80% 45%;
        --accent-foreground: 0 0% 100%;
        --destructive: 0 84.2% 60.2%;
        --destructive-foreground: 0 0% 100%;
        --border: 30 20% 88%;
        --input: 30 20% 88%;
        --ring: 30 90% 50%;
        --radius: 0.5rem;
    }
    
    body {
        background-color: hsl(var(--background));
        color: hsl(var(--foreground));
    }
    
    .container {
        width: 100%;
        margin-left: auto;
        margin-right: auto;
        padding-left: 1rem;
        padding-right: 1rem;
    }
    
    @media (min-width: 640px) {
        .container {
            max-width: 640px;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    }
    
    @media (min-width: 1024px) {
        .container {
            max-width: 1024px;
        }
    }
    
    @media (min-width: 1280px) {
        .container {
            max-width: 1280px;
        }
    }


@layer components {
    .container {
        max-width: 1280px;
    }
    }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Page Content -->
        <main>
                @yield('content')
        </main>
    </div>

    @include('components.footer')
    @livewireScripts

</body>
</html>