<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;
use App\Mail\AdminBookingNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Check if a car is available for the provided date range.
     */
    public function checkAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'car_id' => 'required|exists:cars,id',
            'pickup_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after:pickup_date',
        ]);

        if ($validator->fails()) {
            $messages = collect($validator->errors()->all())->implode(' ');
            return response()->json([
                'available' => false,
                'message' => $messages ?: 'Please check the selected dates.',
                'errors' => $validator->errors(),
            ], 200);
        }

        $data = $validator->validated();
        $car = Car::findOrFail($data['car_id']);

        $available = $car->isAvailable($data['pickup_date'], $data['return_date']);

        return response()->json([
            'available' => $available,
            'message' => $available ? 'Car is available for the selected dates.' : 'Selected dates overlap with an existing booking.',
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pickup_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after:pickup_date',
            'message' => 'nullable|string',
        ]);
        
        // Get the car details first
        $car = Car::findOrFail($validated['car_id']);

        // Enforce availability check to prevent overlapping bookings
        if (! $car->isAvailable($validated['pickup_date'], $validated['return_date'])) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, this car is already booked in the selected date range. Please choose different dates.',
                'errors' => [
                    'date_range' => ['Selected dates overlap with an existing booking.'],
                ],
            ], 422);
        }
        
        // Begin transaction for data consistency
        return DB::transaction(function () use ($validated, $car) {
          
        // Calculate total price
        $pickup = new \DateTime($validated['pickup_date']);
        $return = new \DateTime($validated['return_date']);
        $days = $return->diff($pickup)->days + 1; // +1 to include the start day
        $totalPrice = $days * $car->price;

        // Create booking
        $booking = Booking::create([
            'car_id' => $validated['car_id'],
            'name' => $validated['name'],
            'car_name' => $car->name,
            'email' => $validated['email'],
            'pickup_date' => $validated['pickup_date'],
            'return_date' => $validated['return_date'],
            'message' => $validated['message'] ?? null,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

            // Send confirmation email to customer (uncomment when mail classes are ready)
            try {
                Mail::to($validated['email'])->send(new BookingConfirmation($booking, $car));
                
                // Send notification to admin
                Mail::to(env('ADMIN_EMAIL', 'admin@example.com'))->send(new AdminBookingNotification($booking, $car));
                
            } catch (\Exception $e) {
                // Log the error but don't fail the booking
                \Log::error('Failed to send booking emails: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Booking request submitted successfully! We will contact you shortly to confirm your booking.',
                'booking' => $booking
            ]);
        });
    }
}
