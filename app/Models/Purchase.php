<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Purchase extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'ar',
        'cegnev',
        'darab',
        'car_id'
    ];
    public $timestamps = false;

    public function cars() {
        return $this->belongsTo(Car::class);
    }
}
