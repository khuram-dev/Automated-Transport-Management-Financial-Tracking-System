<table class="w-full text-sm"><thead><tr class="text-left border-b"><th class="py-2">#</th><th>Client</th><th>Route</th><th>Vehicle</th><th>Driver</th><th>Status</th><th class="text-right">Freight</th><th class="text-right">Expenses</th><th class="text-right">Profit</th><th class="text-right">Outstanding</th><th></th></tr></thead>
<tbody>@forelse($bookings as $b)<tr class="border-b hover:bg-slate-50">
<td class="py-2">{{ $b->id }}</td><td>{{ $b->client->name ?? '-' }}</td><td>{{ $b->from_city }} → {{ $b->to_city }}</td>
<td>{{ $b->vehicle->plate_number ?? '-' }}</td><td>{{ $b->driver->name ?? '-' }}</td>
<td><span class="px-2 py-0.5 rounded text-xs font-semibold {{ ['pending'=>'bg-amber-100 text-amber-800','in_transit'=>'bg-blue-100 text-blue-800','delivered'=>'bg-emerald-100 text-emerald-800','paid'=>'bg-slate-200 text-slate-700'][$b->status] ?? 'bg-slate-100' }}">{{ str_replace('_',' ',ucfirst($b->status)) }}</span></td>
<td class="text-right">{{ number_format($b->freight_amount) }}</td><td class="text-right">{{ number_format($b->totalExpenses()) }}</td>
<td class="text-right font-semibold {{ $b->profit()>=0?'text-emerald-700':'text-red-600' }}">{{ number_format($b->profit()) }}</td>
<td class="text-right">{{ number_format($b->outstanding()) }}</td>
<td><a class="text-blue-600" href="{{ route('bookings.show',$b) }}">View</a></td></tr>
@empty<tr><td colspan="11" class="py-4 text-center text-slate-400">No bookings yet.</td></tr>@endforelse</tbody></table>
