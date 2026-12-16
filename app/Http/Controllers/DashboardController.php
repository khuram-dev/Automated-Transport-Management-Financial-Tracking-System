<?php
namespace App\Http\Controllers;
use App\Models\{Vehicle,Driver,Client,Booking,TripExpense,Payment};
class DashboardController extends Controller{
 public function __invoke(){
  $bookings=Booking::with(['client','vehicle','driver','expenses','payments'])->latest()->get();
  $stats=['vehicles'=>Vehicle::count(),'drivers'=>Driver::count(),'clients'=>Client::count(),
   'active_trips'=>Booking::where('status','in_transit')->count(),'pending'=>Booking::where('status','pending')->count(),
   'revenue'=>(float)Booking::sum('freight_amount'),'expenses'=>(float)TripExpense::sum('amount'),
   'collected'=>(float)Payment::sum('amount')];
  $stats['profit']=$stats['revenue']-$stats['expenses'];
  $stats['outstanding']=$stats['revenue']-$stats['collected'];
  return view('dashboard',compact('stats','bookings'));
 }
}
