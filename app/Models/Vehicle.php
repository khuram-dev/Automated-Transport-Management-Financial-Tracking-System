<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Vehicle extends Model{protected $fillable=['plate_number','type','make','model','capacity_tons','status']; public function bookings(){return $this->hasMany(Booking::class);}}
