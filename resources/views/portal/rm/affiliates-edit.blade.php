@extends('layouts.portal')

@section('title', 'Edit Affiliate')

@section('content')
<h1 class="text-2xl font-bold text-text-heading mb-6">Edit Affiliate — {{ $affiliate->name }}</h1>
@if($affiliate->referral_code)
    <p class="text-sm text-text-muted mb-4">Referral code: <span class="font-mono bg-gray-200 px-2 py-0.5 rounded">{{ $affiliate->referral_code }}</span></p>
@endif

<form action="{{ route('rm.affiliates.update', $affiliate) }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-3xl">
    @csrf @method('PUT')
    @include('portal.rm._affiliate-form', ['affiliate' => $affiliate])
    <div class="flex gap-3 mt-6">
        <button class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-6 py-2 rounded-lg font-semibold">Save</button>
        <a href="{{ route('rm.affiliates.index') }}" class="px-6 py-2 border rounded-lg">Cancel</a>
    </div>
</form>
@endsection
