@extends('layouts.app')@section('content')
<div class="max-w-md mx-auto mt-16 bg-white rounded-xl shadow p-8">
<h1 class="text-2xl font-bold mb-1">🚛 Transport System</h1><p class="text-sm text-slate-500 mb-6">Fleet, bookings aur Hisab Kitab — ek hi jagah.</p>
<form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
<div><label class="block text-sm font-medium">Email</label><input name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full border rounded px-3 py-2"></div>
<div><label class="block text-sm font-medium">Password</label><input name="password" type="password" required class="mt-1 w-full border rounded px-3 py-2"></div>
@error('email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
<button class="w-full bg-slate-900 text-white py-2 rounded font-semibold">Login</button></form>
<p class="text-xs text-slate-400 mt-4">Demo: admin@transport.local / password</p></div>
@endsection
