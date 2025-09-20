<x-mail::message>
# New Booking Received

A new booking has been submitted through the website. Here are the details:

## Trip Details
@if($booking->car_name)
- **Car Name:** {{ $booking->car_name }}
@endif
- **Pickup Date:** {{ $booking->pickup_date }}
- **Return Date:** {{ $booking->return_date }}

## Contact Information
- **Name:** {{ $booking->name }}
- **Email:** {{ $booking->email }}

## Additional Information
- **Submitted At:** {{ $booking->created_at->format('F j, Y \a\t g:i A') }}

You can view all bookings in the database or set up an admin dashboard to manage them.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
