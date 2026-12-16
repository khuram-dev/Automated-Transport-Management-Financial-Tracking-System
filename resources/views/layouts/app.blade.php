<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title ?? 'Transport System' }} — Fleet Management</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-100 text-slate-800">
@auth
<header class="bg-slate-900 text-white"><div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
<a href="{{ route('dashboard') }}" class="font-bold text-lg">🚛 Transport System</a>
<nav class="flex flex-wrap gap-3 text-sm">
@foreach(['dashboard'=>'Dashboard','vehicles.index'=>'Vehicles','drivers.index'=>'Drivers','clients.index'=>'Clients','bookings.index'=>'Bookings','expenses.index'=>'Expenses','payments.index'=>'Payments'] as $r=>$label)
<a class="hover:text-amber-300 {{ request()->routeIs(str_replace('.index','.*',$r))||request()->routeIs($r)?'text-amber-300 font-semibold':'' }}" href="{{ route($r) }}">{{ $label }}</a>
@endforeach</nav>
<span class="ml-auto text-sm text-slate-300">{{ auth()->user()->name }} ({{ str_replace('_',' ',auth()->user()->role) }})</span>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="bg-slate-700 px-3 py-1 rounded text-sm">Logout</button></form>
</div></header>
@endauth
<main class="max-w-7xl mx-auto px-4 py-6">
@if(session('success'))<div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-2 rounded mb-4">{{ session('success') }}</div>@endif
@yield('content')</main>
<footer class="text-center text-xs text-slate-500 pb-6">Cloud-Based Logistics &amp; Fleet Management System — Final Year Project</footer>
</body></html>
