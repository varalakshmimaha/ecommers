@extends('layouts.portal')

@section('title', 'My Earnings')

@section('content')
<h1 class="text-2xl font-bold text-text-heading mb-6">My Earnings</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @foreach(['pending' => 'yellow', 'approved' => 'blue', 'paid' => 'green', 'reversed' => 'red'] as $status => $color)
        <div class="bg-{{ $color }}-50 border border-{{ $color }}-200 rounded-xl p-4">
            <div class="text-xs uppercase text-{{ $color }}-700 font-semibold">{{ $status }}</div>
            <div class="text-2xl font-bold text-text-heading mt-1">₹{{ number_format($summary[$status], 2) }}</div>
        </div>
    @endforeach
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Order #</th>
                <th class="px-4 py-3 text-right">Base</th>
                <th class="px-4 py-3 text-right">%</th>
                <th class="px-4 py-3 text-right">Amount</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($commissions as $c)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $c->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-2">#{{ $c->order_id }}</td>
                    <td class="px-4 py-2 text-right">₹{{ number_format($c->base_amount, 2) }}</td>
                    <td class="px-4 py-2 text-right">{{ $c->percentage }}%</td>
                    <td class="px-4 py-2 text-right font-semibold">₹{{ number_format($c->amount, 2) }}</td>
                    <td class="px-4 py-2 uppercase text-xs">{{ $c->status }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-text-muted">No commissions yet — earnings appear once your team drives orders.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $commissions->links() }}</div>
@endsection
