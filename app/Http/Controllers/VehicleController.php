<?php
namespace App\Http\Controllers;
use App\Models\Vehicle;
class VehicleController extends CrudController{
 protected string $model=Vehicle::class; protected string $title='Vehicles'; protected string $route='vehicles';
 protected array $fields=[['plate_number','Plate Number','text'],['type','Type','text'],['make','Make','text'],['model','Model','text'],['capacity_tons','Capacity (tons)','number'],['status','Status','select',['available','on_trip','maintenance']]]; protected array $rules=['plate_number'=>'required|string|max:30','type'=>'required|string|max:50','make'=>'nullable|string|max:50','model'=>'nullable|string|max:50','capacity_tons'=>'nullable|integer|min:0','status'=>'required|in:available,on_trip,maintenance'];
}
