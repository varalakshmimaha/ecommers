@extends('layouts.frontend')

@section('title', 'Become a Referral Partner')

@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="max-w-4xl mx-auto">

        {{-- Hero --}}
        <div class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson rounded-2xl p-8 md:p-10 text-white shadow-lg mb-8">
            <h1 class="text-3xl md:text-4xl font-bold mb-3">Become a Referral Partner</h1>
            <p class="opacity-95 text-base md:text-lg max-w-2xl">
                Earn 5% commission on every order placed through your unique referral link.
                Share with friends, family and followers — get paid for every successful purchase.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 text-sm">
                <div class="bg-white/15 rounded-lg px-4 py-3 backdrop-blur">
                    <div class="font-semibold">1. Apply</div>
                    <div class="opacity-90">Submit this form — we already have your name &amp; contact.</div>
                </div>
                <div class="bg-white/15 rounded-lg px-4 py-3 backdrop-blur">
                    <div class="font-semibold">2. Get Approved</div>
                    <div class="opacity-90">Admin reviews within 48 hours.</div>
                </div>
                <div class="bg-white/15 rounded-lg px-4 py-3 backdrop-blur">
                    <div class="font-semibold">3. Earn</div>
                    <div class="opacity-90">Share your link, earn on every sale.</div>
                </div>
            </div>
        </div>

        {{-- Signed-in user banner --}}
        <div class="bg-white rounded-xl shadow p-4 mb-6 flex items-center justify-between">
            <div class="text-sm">
                <div class="text-text-muted">Applying as</div>
                <div class="font-semibold text-text-heading">{{ $user->name ?? 'Guest' }} · {{ $user->mobile }} · {{ $user->email ?? '—' }}</div>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6">
                <p class="font-semibold mb-1">Please fix the following:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('become.affiliate.submit') }}" method="POST" enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow-lg p-6 md:p-8 space-y-8">
            @csrf

            {{-- Address --}}
            <section>
                <h2 class="text-lg font-semibold text-text-heading mb-4 pb-2 border-b border-gray-100">Address</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">Street Address <span class="text-red-500">*</span></label>
                        <input type="text" name="address" required maxlength="255" value="{{ old('address') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">City <span class="text-red-500">*</span></label>
                        <input type="text" name="city" required maxlength="80" value="{{ old('city') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">State <span class="text-red-500">*</span></label>
                        <input type="text" name="state" required maxlength="80" value="{{ old('state') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Pincode <span class="text-red-500">*</span></label>
                        <input type="text" name="pincode" required pattern="[0-9]{6}" maxlength="6" value="{{ old('pincode') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                </div>
            </section>

            {{-- Payout --}}
            <section>
                <h2 class="text-lg font-semibold text-text-heading mb-2 pb-2 border-b border-gray-100">Payout Details</h2>
                <p class="text-xs text-text-muted mb-4">Provide either bank details <strong>or</strong> UPI ID (both is fine).</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Bank Name</label>
                        <input type="text" name="bank_name" maxlength="100" value="{{ old('bank_name') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Account Holder</label>
                        <input type="text" name="account_holder" maxlength="100" value="{{ old('account_holder') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Account Number</label>
                        <input type="text" name="account_number" maxlength="30" value="{{ old('account_number') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">IFSC</label>
                        <input type="text" name="ifsc" maxlength="15" value="{{ old('ifsc') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">UPI ID</label>
                        <input type="text" name="upi_id" maxlength="100" value="{{ old('upi_id') }}" placeholder="yourname@upi"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                </div>
            </section>

            {{-- KYC --}}
            <section>
                <h2 class="text-lg font-semibold text-text-heading mb-4 pb-2 border-b border-gray-100">KYC (Optional)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">PAN</label>
                        <input type="text" name="pan_number" maxlength="20" value="{{ old('pan_number') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 uppercase focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Aadhaar last 4 digits</label>
                        <input type="text" name="aadhaar_last4" pattern="[0-9]{4}" maxlength="4" value="{{ old('aadhaar_last4') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">KYC Document (jpg/png/pdf, max 4MB)</label>
                        <input type="file" name="kyc_doc" accept=".jpg,.jpeg,.png,.pdf"
                               class="w-full text-sm">
                    </div>
                </div>
            </section>

            {{-- Terms --}}
            <div class="flex items-start gap-3">
                <input type="checkbox" name="terms" value="1" id="terms" {{ old('terms') ? 'checked' : '' }}
                       class="mt-1 w-4 h-4 accent-brand-gold">
                <label for="terms" class="text-sm text-text-muted">
                    I agree that commissions are paid on approved orders only, and are subject to order fulfilment and the platform's referral terms.
                </label>
            </div>

            <button type="submit"
                    class="w-full md:w-auto bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white font-semibold px-8 py-3 rounded-lg shadow hover:opacity-95">
                Join as Affiliate
            </button>
        </form>
    </div>
</div>
@endsection
