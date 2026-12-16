@extends('layouts.app')@section('content')
<div class="flex items-center mb-4"><h1 class="text-2xl font-bold">Booking #{{ $booking->id }} — {{ $booking->from_city }} → {{ $booking->to_city }}</h1>
<a href="{{ route('bookings.edit',$booking) }}" class="ml-auto bg-slate-900 text-white px-4 py-2 rounded">Edit</a></div>
<div class="grid md:grid-cols-3 gap-4 mb-6">
<div class="bg-white rounded-xl shadow p-4"><h3 class="font-bold mb-2">Details</h3><p class="text-sm">Client: {{ $booking->client->name }}<br>Vehicle: {{ $booking->vehicle->plate_number ?? '-' }}<br>Driver: {{ $booking->driver->name ?? '-' }}<br>Cargo: {{ $booking->cargo }}<br>Date: {{ $booking->booking_date->format('d M Y') }}</p>
<form method="POST" action="{{ route('bookings.status',$booking) }}" class="mt-3 flex gap-2">@csrf @method('PATCH')
<select name="status" class="border rounded px-2 py-1 text-sm">@foreach(['pending','in_transit','delivered','paid'] as $s)<option value="{{ $s }}" @selected($booking->status===$s)>{{ str_replace('_',' ',ucfirst($s)) }}</option>@endforeach</select>
<button class="bg-amber-500 text-white px-3 py-1 rounded text-sm">Update Status</button></form></div>
<div class="bg-white rounded-xl shadow p-4"><h3 class="font-bold mb-2">Hisab Kitab</h3><p class="text-sm">Freight: PKR {{ number_format($booking->freight_amount) }}<br>Expenses: PKR {{ number_format($booking->totalExpenses()) }}<br><strong>Profit: PKR {{ number_format($booking->profit()) }}</strong><br>Paid: PKR {{ number_format($booking->totalPaid()) }}<br>Outstanding: PKR {{ number_format($booking->outstanding()) }}</p></div>
<div class="bg-white rounded-xl shadow p-4"><h3 class="font-bold mb-2">Quick Add</h3>
<a class="block text-blue-600 text-sm mb-1" href="{{ route('expenses.create') }}">+ Add expense (Booking ID {{ $booking->id }})</a>
<a class="block text-blue-600 text-sm" href="{{ route('payments.create') }}">+ Add payment (Booking ID {{ $booking->id }})</a></div></div>
<div class="grid md:grid-cols-2 gap-4">
<div class="bg-white rounded-xl shadow p-4"><h3 class="font-bold mb-2">Expenses</h3><table class="w-full text-sm">@forelse($booking->expenses as $e)<tr class="border-b"><td class="py-1">{{ ucfirst($e->category) }}</td><td>{{ $e->description }}</td><td class="text-right">{{ number_format($e->amount) }}</td></tr>@empty<tr><td class="text-slate-400">No expenses.</td></tr>@endforelse</table></div>
<div class="bg-white rounded-xl shadow p-4"><h3 class="font-bold mb-2">Payments</h3><table class="w-full text-sm">@forelse($booking->payments as $p)<tr class="border-b"><td class="py-1">{{ $p->payment_date->format('d M Y') }}</td><td>{{ str_replace('_',' ',ucfirst($p->method)) }}</td><td class="text-right">{{ number_format($p->amount) }}</td></tr>@empty<tr><td class="text-slate-400">No payments.</td></tr>@endforelse</table></div></div>
@endsection
