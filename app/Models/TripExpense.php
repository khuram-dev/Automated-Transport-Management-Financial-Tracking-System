<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TripExpense extends Model{protected $fillable=['booking_id','category','amount','expense_date','description']; public function booking(){return $this->belongsTo(Booking::class);} protected function casts():array{return ['expense_date'=>'date','amount'=>'decimal:2'];}}
