<?php
namespace App\Http\Controllers;
use App\Models\Client;
class ClientController extends CrudController{
 protected string $model=Client::class; protected string $title='Clients'; protected string $route='clients';
 protected array $fields=[['name','Name','text'],['company','Company','text'],['phone','Phone','text'],['email','Email','email'],['city','City','text']]; protected array $rules=['name'=>'required|string|max:100','company'=>'nullable|string|max:100','phone'=>'required|string|max:30','email'=>'nullable|email','city'=>'nullable|string|max:50'];
}
