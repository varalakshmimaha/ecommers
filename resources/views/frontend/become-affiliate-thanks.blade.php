@extends('layouts.frontend')

@section('title', 'Application Received')

@section('content')
<div class="container mx-auto px-4 py-20">
    <div class="max-w-lg mx-auto text-center bg-white rounded-2xl shadow p-8">
        <div class="w-16 h-16 mx-auto bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-text-heading mb-2">
            @if(($status ?? null) === 'pending') Application Under Review
            @else Application Submitted
            @endif
        </h1>
        <p class="text-text-body mb-6">
            Thank you for applying to become a referral partner. Our team will review your details and
            notify you within <strong>48 hours</strong> with your approval status and unique referral link.
        </p>
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 text-sm mb-6">
                {{ session('success') }}
            </div>
        @endif
        <div class="flex gap-3 justify-center">
            <a href="{{ route('user.dashboard') }}"
               class="inline-block bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg">
                Go to Dashboard
            </a>
            <a href="{{ route('home') }}" class="inline-block border border-gray-300 text-text-heading px-6 py-3 rounded-lg font-semibold">Home</a>
        </div>
    </div>
</div>
@endsection
