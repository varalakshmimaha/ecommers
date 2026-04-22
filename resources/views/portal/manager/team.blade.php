@extends('layouts.portal')

@section('title', 'My Team')

@section('content')
<h1 class="text-2xl font-bold text-text-heading mb-6">My Team</h1>

@forelse($rms as $rm)
    <div class="bg-white rounded-xl shadow mb-4 overflow-hidden">
        <div class="px-5 py-3 bg-gradient-to-r from-brand-gold/10 via-brand-amber/10 to-brand-crimson/10 flex items-center justify-between">
            <div>
                <span class="font-semibold">{{ $rm->name }}</span>
                <span class="ml-2 bg-brand-amber/20 text-brand-amber text-xs px-2 py-0.5 rounded uppercase font-semibold">RM</span>
                <span class="ml-2 text-xs text-text-muted">{{ $rm->mobile }}</span>
            </div>
            <span class="text-xs text-text-muted">{{ $rm->children->count() }} affiliate(s)</span>
        </div>
        @if($rm->children->isEmpty())
            <div class="px-10 py-3 text-sm text-text-muted italic">No affiliates under this RM.</div>
        @else
            @foreach($rm->children as $agt)
                <div class="px-10 py-2 border-t flex items-center justify-between">
                    <div class="text-sm">
                        <span class="font-medium">{{ $agt->name }}</span>
                        <span class="ml-2 bg-brand-crimson/10 text-brand-crimson text-xs px-2 py-0.5 rounded uppercase font-semibold">Affiliate</span>
                        @if($agt->referral_code)
                            <span class="ml-2 text-xs font-mono bg-gray-200 px-1.5 py-0.5 rounded">{{ $agt->referral_code }}</span>
                        @endif
                    </div>
                    <div class="text-xs text-text-muted">{{ $agt->mobile }} · {{ strtoupper($agt->affiliate_status) }}</div>
                </div>
            @endforeach
        @endif
    </div>
@empty
    <div class="bg-white rounded-xl shadow p-10 text-center text-text-muted">No RMs yet. <a href="{{ route('manager.rms.create') }}" class="text-brand-gold hover:underline font-semibold">Add one →</a></div>
@endforelse
@endsection
