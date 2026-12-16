@extends('layouts.app')@section('content')
<h1 class="text-2xl font-bold mb-4">Dashboard</h1>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
@foreach([['Vehicles',$stats['vehicles']],['Drivers',$stats['drivers']],['Clients',$stats['clients']],['Active Trips',$stats['active_trips']],['Pending Bookings',$stats['pending']],['Revenue (PKR)',number_format($stats['revenue'])],['Expenses (PKR)',number_format($stats['expenses'])],['Profit (PKR)',number_format($stats['profit'])],['Collected (PKR)',number_format($stats['collected'])],['Outstanding (PKR)',number_format($stats['outstanding'])]] as [$label,$val])
<div class="bg-white rounded-xl shadow p-4"><div class="text-xs uppercase text-slate-500">{{ $label }}</div><div class="text-2xl font-bold">{{ $val }}</div></div>
@endforeach</div>
<div class="bg-white rounded-xl shadow p-4 overflow-x-auto"><h2 class="font-bold mb-3">Recent Bookings</h2>
@include('bookings._table',['bookings'=>$bookings->take(10)])</div>
@endsection
