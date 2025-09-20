<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'price',
        'description',
        'passenger',
        'doors',
    ];
    //
    public function isAvailable($pickupDate, $returnDate)
    {
        // Overlap exists if: existing.pickup_date <= new_return AND existing.return_date >= new_pickup
        // Therefore, available when NO such overlap exists
        return !Booking::where('car_id', $this->id)
            ->where(function ($query) use ($pickupDate, $returnDate) {
                $query->whereDate('pickup_date', '<=', $returnDate)
                      ->whereDate('return_date', '>=', $pickupDate);
            })
            ->exists();
    }
}
