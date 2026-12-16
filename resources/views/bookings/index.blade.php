@extends('layouts.app')@section('content')
<div class="flex items-center mb-4"><h1 class="text-2xl font-bold">Bookings / Trips</h1>
<a href="{{ route('bookings.create') }}" class="ml-auto bg-slate-900 text-white px-4 py-2 rounded">+ New Booking</a></div>
<div class="flex gap-2 mb-4 text-sm"><a class="px-3 py-1 bg-white rounded shadow" href="{{ route('bookings.index') }}">All</a>
@foreach(['pending','in_transit','delivered','paid'] as $s)<a class="px-3 py-1 rounded shadow {{ $status===$s?'bg-slate-900 text-white':'bg-white' }}" href="{{ route('bookings.index',['status'=>$s]) }}">{{ str_replace('_',' ',ucfirst($s)) }}</a>@endforeach</div>
<div class="bg-white rounded-xl shadow p-4 overflow-x-auto">@include('bookings._table')<div class="mt-4">{{ $bookings->links() }}</div></div>
@endsection
