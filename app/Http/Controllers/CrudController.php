<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
abstract class CrudController extends Controller{
 protected string $model; protected string $title; protected string $route; protected array $fields; protected array $rules;
 public function index(){$items=$this->model::latest()->paginate(20);return view('crud.index',['title'=>$this->title,'route'=>$this->route,'fields'=>$this->fields,'items'=>$items]);}
 public function create(){return view('crud.form',['title'=>$this->title,'route'=>$this->route,'fields'=>$this->fields,'item'=>null]);}
 public function store(Request $r){$this->model::create($r->validate($this->rules));return redirect()->route($this->route.'.index')->with('success',$this->title.' saved.');}
 public function edit($id){$item=$this->model::findOrFail($id);return view('crud.form',['title'=>$this->title,'route'=>$this->route,'fields'=>$this->fields,'item'=>$item]);}
 public function update(Request $r,$id){$this->model::findOrFail($id)->update($r->validate($this->rules));return redirect()->route($this->route.'.index')->with('success',$this->title.' updated.');}
 public function destroy($id){$this->model::findOrFail($id)->delete();return back()->with('success',$this->title.' deleted.');}
}
