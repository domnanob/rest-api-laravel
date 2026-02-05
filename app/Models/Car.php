<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Car extends Model
{
    //
    use HasFactory, Notifiable;
    protected $fillable = [
        "rendszam",
        "fogyasztas",
        "szin",
        "marka"
    ];
    public $timestamps = false;

    public function purchases() {
        return $this->hasMany(Purchase::class, "car_id", "id");
    }
}
