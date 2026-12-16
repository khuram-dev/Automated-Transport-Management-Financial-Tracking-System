<?php
namespace Database\Seeders;
use App\Models\{User,Vehicle,Driver,Client,Booking,TripExpense,Payment};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder{
 public function run():void{
  User::updateOrCreate(['email'=>'admin@transport.local'],['name'=>'Khuram Shehzad','password'=>Hash::make('password'),'role'=>'super_admin']);
  User::updateOrCreate(['email'=>'manager@transport.local'],['name'=>'Fleet Manager','password'=>Hash::make('password'),'role'=>'fleet_manager']);
  $vehicles=collect([
   ['LES-1234','Mazda Truck','Mazda','Titan',5,'available'],['LEB-5678','Hino Truck','Hino','500 Series',10,'on_trip'],
   ['MNA-9012','Trailer','Hino','Profia',25,'on_trip'],['FSD-3456','Bedford Truck','Bedford','TJ',8,'available'],
   ['RWP-7890','Container Truck','Isuzu','Forward',12,'maintenance'],['KHI-2468','Trailer','UD','Quester',30,'available'],
  ])->map(fn($v)=>Vehicle::create(['plate_number'=>$v[0],'type'=>$v[1],'make'=>$v[2],'model'=>$v[3],'capacity_tons'=>$v[4],'status'=>$v[5]]));
  $drivers=collect([
   ['Muhammad Aslam','0301-1234567'],['Rashid Mehmood','0321-2345678'],['Imran Shahid','0333-3456789'],
   ['Naveed Akhtar','0345-4567890'],['Shahid Iqbal','0300-5678901'],['Zahid Hussain','0312-6789012'],
  ])->map(fn($d,$i)=>Driver::create(['name'=>$d[0],'phone'=>$d[1],'cnic'=>'35202-123456'.($i+1).'-1','license_number'=>'DL-'.(1000+$i),'status'=>$i<2?'on_trip':'available']));
  $clients=collect([
   ['Ali Raza','Raza Traders','0302-1112233','Lahore'],['Bilal Ahmed','Bilal Steel','0322-2223344','Karachi'],
   ['Usman Ghani','Ghani Textiles','0334-3334455','Faisalabad'],['Hassan Javed','Javed Foods','0346-4445566','Multan'],
   ['Omar Farooq','Farooq Cement','0301-5556677','Bahawalpur'],
  ])->map(fn($c)=>Client::create(['name'=>$c[0],'company'=>$c[1],'phone'=>$c[2],'city'=>$c[3]]));
  $data=[
   [0,1,0,'Bahawalpur','Lahore','Wheat bags',85000,'in_transit',-2,[['fuel',18000],['toll',3500],['kharcha',4000]],[30000]],
   [1,2,1,'Karachi','Lahore','Steel coils',240000,'in_transit',-4,[['fuel',55000],['toll',9000],['commission',12000]],[100000]],
   [2,0,2,'Faisalabad','Karachi','Textile rolls',175000,'delivered',-9,[['fuel',42000],['toll',7500],['kharcha',6000],['maintenance',8000]],[100000]],
   [3,3,3,'Multan','Islamabad','Food items',120000,'paid',-15,[['fuel',26000],['toll',5000],['kharcha',4500]],[120000]],
   [4,5,4,'Bahawalpur','Karachi','Cement bags',210000,'pending',0,[],[50000]],
   [0,3,5,'Lahore','Peshawar','Machinery',145000,'paid',-20,[['fuel',32000],['toll',6000],['commission',7000]],[145000]],
   [1,0,2,'Karachi','Multan','Electronics',160000,'delivered',-6,[['fuel',38000],['toll',6500],['kharcha',5000]],[80000]],
   [2,5,0,'Lahore','Bahawalpur','Fertilizer',70000,'pending',1,[],[]],
  ];
  foreach($data as $d){
   $b=Booking::create(['client_id'=>$clients[$d[0]]->id,'vehicle_id'=>$vehicles[$d[1]]->id,'driver_id'=>$drivers[$d[2]]->id,
    'from_city'=>$d[3],'to_city'=>$d[4],'cargo'=>$d[5],'freight_amount'=>$d[6],'status'=>$d[7],
    'booking_date'=>now()->addDays($d[8])->toDateString(),'delivery_date'=>in_array($d[7],['delivered','paid'])?now()->addDays($d[8]+3)->toDateString():null]);
   foreach($d[9] as $e) TripExpense::create(['booking_id'=>$b->id,'category'=>$e[0],'amount'=>$e[1],'expense_date'=>now()->addDays($d[8]+1)->toDateString(),'description'=>ucfirst($e[0]).' for trip #'.$b->id]);
   foreach($d[10] as $p) Payment::create(['booking_id'=>$b->id,'amount'=>$p,'method'=>'bank_transfer','payment_date'=>now()->addDays($d[8]+2)->toDateString(),'reference'=>'TRX-'.$b->id.'-'.rand(100,999)]);
  }
 }
}
