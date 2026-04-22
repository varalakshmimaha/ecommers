@extends('layouts.portal')

@section('title', 'RM Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-text-heading">Welcome, {{ $rm->name }}</h1>
    <p class="text-text-muted">Under Manager: {{ $rm->parent?->name ?? '—' }}</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-brand-gold">
        <p class="text-text-muted text-sm">My Affiliates</p>
        <p class="text-3xl font-bold">{{ $affiliates->count() }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-500">
        <p class="text-text-muted text-sm">My Lifetime Earnings</p>
        <p class="text-2xl font-bold">₹{{ number_format($summary['lifetime'], 2) }}</p>
        <p class="text-xs text-text-muted mt-1">Pending ₹{{ number_format($summary['pending'], 2) }} · Paid ₹{{ number_format($summary['paid'], 2) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-500">
        <p class="text-text-muted text-sm">Affiliate Earnings Driven</p>
        <p class="text-2xl font-bold">₹{{ number_format((float) $teamEarnings, 2) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-brand-crimson">
        <p class="text-text-muted text-sm">Commission on sales</p>
        <p class="text-2xl font-bold">3%</p>
        <p class="text-xs text-text-muted">override on your affiliates' subtotal</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-5">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold">My Affiliates</h2>
        <a href="{{ route('rm.affiliates.create') }}" class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Add Affiliate</a>
    </div>
    @if($affiliates->isEmpty())
        <p class="text-text-muted text-center py-8">No affiliates yet. Add your first one.</p>
    @else
        <table class="w-full text-sm">
            <thead class="text-left text-text-muted text-xs uppercase">
                <tr><th class="py-2">Name</th><th class="py-2">Mobile</th><th class="py-2">Code</th><th class="py-2">Status</th><th class="py-2 text-right">Action</th></tr>
            </thead>
            <tbody>
                @foreach($affiliates as $a)
                    <tr class="border-t">
                        <td class="py-2 font-medium">{{ $a->name }}</td>
                        <td class="py-2">{{ $a->mobile }}</td>
                        <td class="py-2 font-mono text-xs">{{ $a->referral_code ?? '—' }}</td>
                        <td class="py-2 uppercase text-xs">{{ $a->affiliate_status }}</td>
                        <td class="py-2 text-right"><a href="{{ route('rm.affiliates.edit', $a) }}" class="text-blue-600 hover:underline">Edit</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
