<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model{protected $fillable=['booking_id','amount','method','payment_date','reference']; public function booking(){return $this->belongsTo(Booking::class);} protected function casts():array{return ['payment_date'=>'date','amount'=>'decimal:2'];}}
