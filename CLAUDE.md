# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Crowned Wild Africa — a Laravel 12 tourism/safari booking platform with a Filament 3.3 admin panel, Livewire interactive components, and Tailwind CSS 4 frontend.

## Common Commands

```bash
# Start all dev services (PHP server, queue, logs, Vite)
composer run dev

# Run tests (clears config cache first)
composer run test

# Run a single test file
php artisan test --filter=TestClassName

# Database migrations
php artisan migrate

# Build frontend for production
npm run build

# Code formatting
./vendor/bin/pint
```

## Architecture

**Backend**: Laravel 12 (PHP 8.2+), Eloquent ORM, SQLite database by default.

**Admin Panel**: Filament 3.3 at `/admin`. Resources in `app/Filament/Resources/` manage Packages, Bookings, BlogPosts, and TeamMembers.

**Interactive Components**: Livewire components in `app/Livewire/` (BookingWizard, ContactForm, PackageMetrics) with views in `resources/views/livewire/`.

**Frontend**: Tailwind CSS 4 + Alpine.js 3 + Vite 6. Entry points: `resources/css/app.css`, `resources/js/app.js`. Custom HSL-based color system via CSS variables.

**Key Models**: Package (tour packages with JSON-cast itineraries/inclusions), BlogPost (soft deletes, auto-slug), Booking, Contact. Section models (SectionFour, SectionFive, etc.) store CMS-managed homepage content.

**Email**: Mail classes in `app/Mail/` send booking/contact notifications. Mail driver defaults to `log` in development.

**Queue/Cache/Session**: All use database driver.

## Key Conventions

- Routes are defined in `routes/web.php` (no API routes)
- Packages and blog posts use slug-based URLs
- Blade layouts in `resources/views/layouts/`, partials in `resources/views/partials/`
- Filament resources follow standard Filament 3 patterns (Resource, ListPage, CreatePage, EditPage)
