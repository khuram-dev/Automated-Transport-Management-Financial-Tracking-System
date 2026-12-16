<?php
namespace App\Http\Controllers;
use App\Models\{Booking,Client,Vehicle,Driver};
use Illuminate\Http\Request;
class BookingController extends Controller{
 private function rules(){return ['client_id'=>'required|exists:clients,id','vehicle_id'=>'nullable|exists:vehicles,id','driver_id'=>'nullable|exists:drivers,id','from_city'=>'required|string|max:80','to_city'=>'required|string|max:80','cargo'=>'required|string|max:120','freight_amount'=>'required|numeric|min:0','status'=>'required|in:pending,in_transit,delivered,paid','booking_date'=>'required|date','delivery_date'=>'nullable|date','notes'=>'nullable|string'];}
 private function options(){return ['clients'=>Client::orderBy('name')->get(),'vehicles'=>Vehicle::orderBy('plate_number')->get(),'drivers'=>Driver::orderBy('name')->get()];}
 public function index(Request $r){$q=Booking::with(['client','vehicle','driver','expenses','payments'])->latest();
  if($r->filled('status'))$q->where('status',$r->status);
  return view('bookings.index',['bookings'=>$q->paginate(20),'status'=>$r->status]);}
 public function create(){return view('bookings.form',array_merge($this->options(),['booking'=>null]));}
 public function store(Request $r){Booking::create($r->validate($this->rules()));return redirect()->route('bookings.index')->with('success','Booking created.');}
 public function show(Booking $booking){$booking->load(['client','vehicle','driver','expenses','payments']);return view('bookings.show',compact('booking'));}
 public function edit(Booking $booking){return view('bookings.form',array_merge($this->options(),['booking'=>$booking]));}
 public function update(Request $r,Booking $booking){$booking->update($r->validate($this->rules()));return redirect()->route('bookings.show',$booking)->with('success','Booking updated.');}
 public function updateStatus(Request $r,Booking $booking){$booking->update($r->validate(['status'=>'required|in:pending,in_transit,delivered,paid']));return back()->with('success','Status updated.');}
 public function destroy(Booking $booking){$booking->delete();return redirect()->route('bookings.index')->with('success','Booking deleted.');}
}
