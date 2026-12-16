<?php
namespace App\Http\Controllers;
use App\Models\Payment;
class PaymentController extends CrudController{
 protected string $model=Payment::class; protected string $title='Payments'; protected string $route='payments';
 protected array $fields=[['booking_id','Booking ID','number'],['amount','Amount (PKR)','number'],['method','Method','select',['cash','bank_transfer','jazzcash','easypaisa','cheque']],['payment_date','Date','date'],['reference','Reference','text']]; protected array $rules=['booking_id'=>'required|exists:bookings,id','amount'=>'required|numeric|min:0','method'=>'required|in:cash,bank_transfer,jazzcash,easypaisa,cheque','payment_date'=>'required|date','reference'=>'nullable|string|max:100'];
}
