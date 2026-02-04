<?php

namespace App\Http\Controllers;

use App\Models\car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view("cars.index", [
            "cars" => Car::all()
        ]);
    }
    public function create_view() {
        return view("cars.create");
    }
    public function update_view(Car $car) {
        return view("cars.update", ["car" => $car]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            "rendszam" => "required|max:10",
            "fogyasztas" => "required",
            "szin" => "required"
        ]);
        $car = Car::create($request->except(["_token"]));
        return redirect()->route("cars");
    }

    /**
     * Display the specified resource.
     */
    public function show(car $car)
    {
        return view("cars.show", [
            "car" => $car 
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, car $car)
    {
        $car->update($request->except(["_token"]));

        return redirect()->route("cars");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(car $car)
    {
        //
        $car->delete();
        return redirect()->route("cars");
    }
}
