<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model{
 protected $fillable=['client_id','vehicle_id','driver_id','from_city','to_city','cargo','freight_amount','status','booking_date','delivery_date','notes'];
 protected function casts():array{return ['booking_date'=>'date','delivery_date'=>'date','freight_amount'=>'decimal:2'];}
 public function client(){return $this->belongsTo(Client::class);}
 public function vehicle(){return $this->belongsTo(Vehicle::class);}
 public function driver(){return $this->belongsTo(Driver::class);}
 public function expenses(){return $this->hasMany(TripExpense::class);}
 public function payments(){return $this->hasMany(Payment::class);}
 public function totalExpenses():float{return (float)$this->expenses->sum('amount');}
 public function totalPaid():float{return (float)$this->payments->sum('amount');}
 public function profit():float{return (float)$this->freight_amount-$this->totalExpenses();}
 public function outstanding():float{return (float)$this->freight_amount-$this->totalPaid();}
}
