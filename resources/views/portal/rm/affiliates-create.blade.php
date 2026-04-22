@extends('layouts.portal')

@section('title', 'Add Affiliate')

@section('content')
<h1 class="text-2xl font-bold text-text-heading mb-6">Add Affiliate Agent</h1>
<p class="text-text-muted mb-4 text-sm">A unique referral code (AGT…) will be generated automatically. Account is approved on creation.</p>

<form action="{{ route('rm.affiliates.store') }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-3xl">
    @csrf
    @include('portal.rm._affiliate-form', ['affiliate' => null])
    <div class="flex gap-3 mt-6">
        <button class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-6 py-2 rounded-lg font-semibold">Create Affiliate</button>
        <a href="{{ route('rm.affiliates.index') }}" class="px-6 py-2 border rounded-lg">Cancel</a>
    </div>
</form>
@endsection
