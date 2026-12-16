<?php
namespace App\Http\Controllers;
use App\Models\TripExpense;
class TripExpenseController extends CrudController{
 protected string $model=TripExpense::class; protected string $title='Trip Expenses'; protected string $route='expenses';
 protected array $fields=[['booking_id','Booking ID','number'],['category','Category','select',['fuel','toll','maintenance','kharcha','commission','other']],['amount','Amount (PKR)','number'],['expense_date','Date','date'],['description','Description','text']]; protected array $rules=['booking_id'=>'required|exists:bookings,id','category'=>'required|in:fuel,toll,maintenance,kharcha,commission,other','amount'=>'required|numeric|min:0','expense_date'=>'required|date','description'=>'nullable|string|max:255'];
}
