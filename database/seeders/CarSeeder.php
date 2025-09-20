<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // rav4
        \App\Models\Car::create([
            'name' => 'Toyota Rav4',
            'slug' => 'toyota-rav4',
            'image' => 'images/cars/ravfor30-removebg-preview.png',
            'price' => '30',
            'description' => 'A compact and fuel-efficient car for city driving, designed for easy parking, smooth handling, and lower running costs.',
            'passenger' => '2',
            'doors' => '2',
        ]);

        //prado
        \App\Models\Car::create([
            'name' => 'Toyota Prado',
            'slug' => 'toyota-prado',
            'image' => 'images/cars/prado_new11.png',
            'price' => '20',
            'description' => 'A spacious and powerful car for family trips, offering comfort, safety, and reliability for every journey.',
            'passenger' => '7',
            'doors' => '4',
        ]);

        //alphard
        \App\Models\Car::create([
            'name' => 'Toyota Alphard',
            'slug' => 'toyota-alphard',
            'image' => 'images/cars/alphard.png',
            'price' => '25',
            'description' => 'A compact and fuel-efficient car for city driving, designed for easy parking, smooth handling, and lower running costs.',
            'passenger' => '7',
            'doors' => '4',
        ]);

        //corolla
        \App\Models\Car::create([
            'name' => 'Toyota Corolla',
            'slug' => 'toyota-corolla',
            'image' => 'images/cars/corrola.png',
            'price' => '20',
            'description' => 'A comfortable and reliable car for daily commuting, offering smooth performance and low maintenance.',
            'passenger' => '5',
            'doors' => '4',
        ]);

        //coaster bus
        \App\Models\Car::create([
            'name' => 'Toyota Coaster Bus',
            'slug' => 'toyota-coaster-bus',
            'image' => 'images/cars/toyota-coaster-bus.png',
            'price' => '150',
            'description' => 'A spacious and powerful car for family trips, offering comfort, safety, and reliability for every journey.',
            'passenger' => '40',
            'doors' => '2',
        ]);

        // Toyota Noah
        \App\Models\Car::create([
            'name' => 'Toyota Noah',
            'slug' => 'toyota-noah',
            'image' => 'images/cars/toyota-noah1.png',
            'price' => '25',
            'description' => 'A premium MPV with luxurious interior and smooth ride quality, perfect for family trips and airport transfers.',
            'passenger' => '8',
            'doors' => '5',
        ]);
       
    }
}
