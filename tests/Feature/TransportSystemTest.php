<?php
namespace Tests\Feature;
use App\Models\{User,Booking,Client,TripExpense,Payment};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class TransportSystemTest extends TestCase{
 use RefreshDatabase;
 public function test_guest_redirected_to_login():void{$this->get('/dashboard')->assertRedirect('/login');}
 public function test_admin_can_login_and_see_dashboard():void{
  $u=User::factory()->create(['role'=>'super_admin']);
  $this->post('/login',['email'=>$u->email,'password'=>'password'])->assertRedirect('/dashboard');
  $this->actingAs($u)->get('/dashboard')->assertOk()->assertSee('Dashboard');}
 public function test_booking_profit_and_outstanding():void{
  $c=Client::create(['name'=>'Test Client','phone'=>'0300-0000000']);
  $b=Booking::create(['client_id'=>$c->id,'from_city'=>'Bahawalpur','to_city'=>'Lahore','cargo'=>'Wheat','freight_amount'=>100000,'status'=>'delivered','booking_date'=>now()->toDateString()]);
  TripExpense::create(['booking_id'=>$b->id,'category'=>'fuel','amount'=>25000,'expense_date'=>now()->toDateString()]);
  Payment::create(['booking_id'=>$b->id,'amount'=>60000,'method'=>'cash','payment_date'=>now()->toDateString()]);
  $b->load(['expenses','payments']);
  $this->assertSame(75000.0,$b->profit()); $this->assertSame(40000.0,$b->outstanding());}
}
