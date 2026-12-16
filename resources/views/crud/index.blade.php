@extends('layouts.app')@section('content')
<div class="flex items-center mb-4"><h1 class="text-2xl font-bold">{{ $title }}</h1>
<a href="{{ route($route.'.create') }}" class="ml-auto bg-slate-900 text-white px-4 py-2 rounded">+ Add</a></div>
<div class="bg-white rounded-xl shadow p-4 overflow-x-auto"><table class="w-full text-sm"><thead><tr class="text-left border-b"><th class="py-2">#</th>@foreach($fields as $f)<th>{{ $f[1] }}</th>@endforeach<th></th></tr></thead>
<tbody>@forelse($items as $item)<tr class="border-b hover:bg-slate-50"><td class="py-2">{{ $item->id }}</td>
@foreach($fields as $f)<td>{{ $item->{$f[0]} instanceof \DateTimeInterface ? $item->{$f[0]}->format('d M Y') : $item->{$f[0]} }}</td>@endforeach
<td class="whitespace-nowrap"><a class="text-blue-600" href="{{ route($route.'.edit',$item->id) }}">Edit</a>
<form method="POST" action="{{ route($route.'.destroy',$item->id) }}" class="inline" onsubmit="return confirm('Delete this record?')">@csrf @method('DELETE')<button class="text-red-600 ml-2">Delete</button></form></td></tr>
@empty<tr><td colspan="{{ count($fields)+2 }}" class="py-4 text-center text-slate-400">No records yet.</td></tr>@endforelse</tbody></table>
<div class="mt-4">{{ $items->links() }}</div></div>
@endsection
