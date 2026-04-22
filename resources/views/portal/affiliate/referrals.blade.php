@extends('layouts.portal')

@section('title', 'My Referrals')

@section('content')
<h1 class="text-2xl font-bold text-text-heading mb-6">My Referrals</h1>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Source</th>
                <th class="px-4 py-3">Referred Customer</th>
                <th class="px-4 py-3">Code Used</th>
            </tr>
        </thead>
        <tbody>
            @forelse($referrals as $r)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $r->created_at->format('d M Y H:i') }}</td>
                    <td class="px-4 py-2 uppercase text-xs">{{ $r->source }}</td>
                    <td class="px-4 py-2">{{ $r->referred?->name ?? 'Guest / not yet registered' }}</td>
                    <td class="px-4 py-2 font-mono text-xs">{{ $r->referral_code }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-text-muted">No referrals yet. Share your link!</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $referrals->links() }}</div>
@endsection
