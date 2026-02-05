<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        //Car::factory()->count(5);
        //csinál 10 autót amelyik mindegyikéhez készít 5 eladást.
        Car::factory(10)->create()->each(function ($car) {
            $purchases = Purchase::factory(5)->make();
            $car->purchases()->saveMany($purchases);
        });
    }
}
