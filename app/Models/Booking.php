<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'car_id',
        'name',
        'email',
        'car_name',
        'pickup_date',
        'return_date',
        'total_price',
        'status',
        'message',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'pickup_date' => 'date',
        'return_date' => 'date',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the car that owns the booking.
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
