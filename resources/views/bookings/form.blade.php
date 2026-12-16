@extends('layouts.app')@section('content')
<h1 class="text-2xl font-bold mb-4">{{ $booking?'Edit':'New' }} Booking</h1>
<form method="POST" action="{{ $booking?route('bookings.update',$booking):route('bookings.store') }}" class="bg-white rounded-xl shadow p-6 grid md:grid-cols-2 gap-4">@csrf @if($booking)@method('PUT')@endif
@php $v=fn($k,$d=null)=>old($k,$booking->$k??$d); @endphp
<div><label class="text-sm font-medium">Client</label><select name="client_id" required class="mt-1 w-full border rounded px-3 py-2"><option value="">Select client</option>@foreach($clients as $c)<option value="{{ $c->id }}" @selected($v('client_id')==$c->id)>{{ $c->name }}{{ $c->company?' — '.$c->company:'' }}</option>@endforeach</select></div>
<div><label class="text-sm font-medium">Vehicle</label><select name="vehicle_id" class="mt-1 w-full border rounded px-3 py-2"><option value="">Select vehicle</option>@foreach($vehicles as $veh)<option value="{{ $veh->id }}" @selected($v('vehicle_id')==$veh->id)>{{ $veh->plate_number }} ({{ $veh->type }})</option>@endforeach</select></div>
<div><label class="text-sm font-medium">Driver</label><select name="driver_id" class="mt-1 w-full border rounded px-3 py-2"><option value="">Select driver</option>@foreach($drivers as $d)<option value="{{ $d->id }}" @selected($v('driver_id')==$d->id)>{{ $d->name }}</option>@endforeach</select></div>
<div><label class="text-sm font-medium">Status</label><select name="status" class="mt-1 w-full border rounded px-3 py-2">@foreach(['pending','in_transit','delivered','paid'] as $s)<option value="{{ $s }}" @selected($v('status','pending')===$s)>{{ str_replace('_',' ',ucfirst($s)) }}</option>@endforeach</select></div>
<div><label class="text-sm font-medium">From City</label><input name="from_city" value="{{ $v('from_city') }}" required class="mt-1 w-full border rounded px-3 py-2"></div>
<div><label class="text-sm font-medium">To City</label><input name="to_city" value="{{ $v('to_city') }}" required class="mt-1 w-full border rounded px-3 py-2"></div>
<div><label class="text-sm font-medium">Cargo</label><input name="cargo" value="{{ $v('cargo') }}" required class="mt-1 w-full border rounded px-3 py-2"></div>
<div><label class="text-sm font-medium">Freight Amount (PKR)</label><input name="freight_amount" type="number" step="0.01" min="0" value="{{ $v('freight_amount') }}" required class="mt-1 w-full border rounded px-3 py-2"></div>
<div><label class="text-sm font-medium">Booking Date</label><input name="booking_date" type="date" value="{{ $v('booking_date')?\Illuminate\Support\Carbon::parse($v('booking_date'))->format('Y-m-d'):now()->format('Y-m-d') }}" required class="mt-1 w-full border rounded px-3 py-2"></div>
<div><label class="text-sm font-medium">Delivery Date</label><input name="delivery_date" type="date" value="{{ $v('delivery_date')?\Illuminate\Support\Carbon::parse($v('delivery_date'))->format('Y-m-d'):'' }}" class="mt-1 w-full border rounded px-3 py-2"></div>
<div class="md:col-span-2"><label class="text-sm font-medium">Notes</label><textarea name="notes" class="mt-1 w-full border rounded px-3 py-2">{{ $v('notes') }}</textarea></div>
@if($errors->any())<div class="md:col-span-2 text-red-600 text-sm">{{ $errors->first() }}</div>@endif
<div class="md:col-span-2"><button class="bg-slate-900 text-white px-6 py-2 rounded font-semibold">Save Booking</button></div></form>
@endsection
