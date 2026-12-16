@extends('layouts.app')@section('content')
<h1 class="text-2xl font-bold mb-4">{{ $item?'Edit':'Add' }} — {{ $title }}</h1>
<form method="POST" action="{{ $item?route($route.'.update',$item->id):route($route.'.store') }}" class="bg-white rounded-xl shadow p-6 grid md:grid-cols-2 gap-4">@csrf @if($item)@method('PUT')@endif
@foreach($fields as $f)<div><label class="text-sm font-medium">{{ $f[1] }}</label>
@if($f[2]==='select')<select name="{{ $f[0] }}" class="mt-1 w-full border rounded px-3 py-2">@foreach($f[3] as $opt)<option value="{{ $opt }}" @selected(old($f[0],$item->{$f[0]}??null)===$opt)>{{ str_replace('_',' ',ucfirst($opt)) }}</option>@endforeach</select>
@else<input name="{{ $f[0] }}" type="{{ $f[2] }}" @if($f[2]==='number')step="any"@endif value="{{ old($f[0], isset($item)&&$item->{$f[0]} instanceof \DateTimeInterface ? $item->{$f[0]}->format('Y-m-d') : ($item->{$f[0]}??'')) }}" class="mt-1 w-full border rounded px-3 py-2">@endif
@error($f[0])<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror</div>@endforeach
<div class="md:col-span-2"><button class="bg-slate-900 text-white px-6 py-2 rounded font-semibold">Save</button>
<a href="{{ route($route.'.index') }}" class="ml-2 text-slate-500">Cancel</a></div></form>
@endsection
