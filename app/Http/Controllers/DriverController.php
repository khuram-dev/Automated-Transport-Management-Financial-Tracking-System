<?php
namespace App\Http\Controllers;
use App\Models\Driver;
class DriverController extends CrudController{
 protected string $model=Driver::class; protected string $title='Drivers'; protected string $route='drivers';
 protected array $fields=[['name','Name','text'],['phone','Phone','text'],['cnic','CNIC','text'],['license_number','License Number','text'],['status','Status','select',['available','on_trip','off_duty']]]; protected array $rules=['name'=>'required|string|max:100','phone'=>'required|string|max:30','cnic'=>'nullable|string|max:20','license_number'=>'nullable|string|max:50','status'=>'required|in:available,on_trip,off_duty'];
}
