@extends('layouts.portal')

@section('title', 'Affiliate Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-text-heading">Welcome, {{ $user->name }}</h1>
    <p class="text-text-muted">Share your link, drive orders, earn 5% on every subtotal.</p>
</div>

<div class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white rounded-xl shadow p-6 mb-6">
    <div class="text-sm opacity-90">Your Referral Code</div>
    <div class="text-3xl font-mono font-bold mb-3">{{ $user->referral_code ?? '—' }}</div>
    <div class="text-sm opacity-90">Your Referral Link</div>
    <div class="flex items-center gap-2 mt-1">
        <input id="refLink" readonly value="{{ $referralLink }}"
               class="flex-1 bg-white text-gray-800 px-3 py-2 rounded border border-white/40 font-mono text-sm">
        <button onclick="navigator.clipboard.writeText(document.getElementById('refLink').value); this.innerText='Copied'"
                class="bg-white text-brand-crimson px-4 py-2 rounded font-semibold text-sm">Copy</button>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-500">
        <p class="text-text-muted text-sm">Lifetime Earnings</p>
        <p class="text-2xl font-bold">₹{{ number_format($summary['lifetime'], 2) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-yellow-500">
        <p class="text-text-muted text-sm">Pending</p>
        <p class="text-2xl font-bold">₹{{ number_format($summary['pending'], 2) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-500">
        <p class="text-text-muted text-sm">Referred Clicks</p>
        <p class="text-3xl font-bold">{{ $referralsCount }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-brand-gold">
        <p class="text-text-muted text-sm">Orders Driven</p>
        <p class="text-3xl font-bold">{{ $ordersCount }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-5">
    <h2 class="font-semibold mb-4">Recent Commissions</h2>
    @if($recent->isEmpty())
        <p class="text-text-muted text-center py-8">No commissions yet. Share your link to start earning.</p>
    @else
        <table class="w-full text-sm">
            <thead class="text-left text-text-muted text-xs uppercase">
                <tr><th class="py-2">Date</th><th class="py-2">Order</th><th class="py-2 text-right">Base</th><th class="py-2 text-right">Amount</th><th class="py-2">Status</th></tr>
            </thead>
            <tbody>
                @foreach($recent as $c)
                    <tr class="border-t">
                        <td class="py-2">{{ $c->created_at->format('d M Y') }}</td>
                        <td class="py-2">#{{ $c->order_id }}</td>
                        <td class="py-2 text-right">₹{{ number_format($c->base_amount, 2) }}</td>
                        <td class="py-2 text-right font-semibold">₹{{ number_format($c->amount, 2) }}</td>
                        <td class="py-2 uppercase text-xs">{{ $c->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4 text-right"><a href="{{ route('affiliate.earnings') }}" class="text-brand-gold hover:underline text-sm font-semibold">See all →</a></div>
    @endif
</div>
@endsection
