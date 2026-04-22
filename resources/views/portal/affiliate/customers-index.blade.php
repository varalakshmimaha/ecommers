@extends('layouts.portal')

@section('title', 'End Customers')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#2b1a10] via-[#3a2417] to-[#4a2b1a] text-white p-6 md:p-8 shadow-xl">
        <div class="absolute -right-12 -top-12 w-56 h-56 bg-gradient-to-br from-brand-gold/30 to-brand-crimson/20 rounded-full blur-3xl"></div>
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-semibold backdrop-blur mb-3 uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/></svg>
                    End Customers
                </div>
                <h1 class="text-2xl md:text-3xl font-bold tracking-tight">Refer Customers Directly</h1>
                <p class="text-white/70 mt-1 text-sm">Add customers you've personally signed up. Each gets a unique referral code linked to you — commission flows on their orders automatically.</p>
            </div>
            <div class="bg-white/10 backdrop-blur rounded-xl p-4 border border-white/10 shrink-0">
                <div class="text-[10px] uppercase tracking-wider text-white/60 font-semibold">Your Code Pattern</div>
                <div class="font-mono font-bold text-lg mt-1">
                    {{ strtoupper(substr(explode(' ', trim($user->name))[0] ?? 'REF', 0, 8)) }}<span class="text-brand-gold">####</span>
                </div>
                <div class="text-[11px] text-white/60 mt-1">First name + 4-digit random</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Create form --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-4">
                <div class="flex items-center gap-2 mb-5">
                    <div class="p-2 bg-gradient-to-br from-brand-gold to-brand-crimson rounded-lg text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <h2 class="text-lg font-bold text-text-heading">Add New Customer</h2>
                </div>

                <form method="POST" action="{{ route('affiliate.customers.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-text-heading mb-1 uppercase tracking-wider">Full Name <span class="text-brand-crimson">*</span></label>
                        <input type="text" name="name" required maxlength="120" value="{{ old('name') }}"
                               class="w-full px-3 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-gold focus:border-brand-gold text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-heading mb-1 uppercase tracking-wider">Mobile <span class="text-brand-crimson">*</span></label>
                        <input type="tel" name="mobile" required pattern="[0-9]{10}" maxlength="10" value="{{ old('mobile') }}"
                               placeholder="10-digit number"
                               class="w-full px-3 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-gold focus:border-brand-gold text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text-heading mb-1 uppercase tracking-wider">Email <span class="text-text-muted font-normal">(optional)</span></label>
                        <input type="email" name="email" maxlength="190" value="{{ old('email') }}"
                               class="w-full px-3 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-brand-gold focus:border-brand-gold text-sm">
                    </div>

                    <div class="bg-brand-gold/5 border border-brand-gold/20 rounded-lg p-3 text-xs text-text-muted">
                        <div class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-brand-gold shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>A unique referral code will be generated. You'll earn 5% on every order they place.</span>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white font-bold px-5 py-2.5 rounded-xl shadow hover:shadow-lg hover:-translate-y-0.5 transition-all text-sm">
                        Add Customer & Generate Code
                    </button>
                </form>
            </div>
        </div>

        {{-- List --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-text-heading">Referred Customers</h2>
                        <p class="text-xs text-text-muted mt-0.5">{{ $referrals->total() }} total · {{ $referrals->where('source', 'manual_code')->count() }} added manually on this page</p>
                    </div>
                </div>

                @if($referrals->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-brand-gold/10 flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a4 4 0 00-3-3.87m-3-3A4 4 0 108 5a4 4 0 008 6z"/></svg>
                        </div>
                        <h3 class="font-bold text-text-heading">No customers yet</h3>
                        <p class="text-xs text-text-muted mt-1">Add your first customer using the form on the left.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($referrals as $r)
                            @php
                                $c = $r->referred;
                                $shareLink = url('/?ref=' . $r->referral_code);
                            @endphp
                            <div class="px-6 py-4 hover:bg-gray-50/60 transition-colors">
                                <div class="flex items-start justify-between gap-4 flex-wrap">
                                    <div class="flex items-start gap-3 min-w-0 flex-1">
                                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-brand-crimson/20 to-brand-crimson/5 flex items-center justify-center text-brand-crimson font-bold text-sm border border-brand-crimson/20 shrink-0">
                                            {{ strtoupper(substr($c->name ?? '?', 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="font-semibold text-text-heading">{{ $c->name ?? '—' }}</span>
                                                @if($r->source === 'manual_code')
                                                    <span class="text-[10px] bg-brand-gold/10 text-brand-gold px-2 py-0.5 rounded-full font-bold uppercase tracking-wider border border-brand-gold/20">Manual</span>
                                                @else
                                                    <span class="text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-bold uppercase tracking-wider border border-blue-200">Link</span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-text-muted mt-0.5 flex items-center gap-2 flex-wrap">
                                                <span>{{ $c->mobile ?? '—' }}</span>
                                                @if($c->email) <span>·</span><span>{{ $c->email }}</span> @endif
                                                <span>·</span>
                                                <span>Added {{ $r->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button"
                                                onclick="copyText('{{ $r->referral_code }}', this, 'Code copied!')"
                                                class="inline-flex items-center gap-1 text-[11px] font-mono bg-gray-900 text-white px-2.5 py-1 rounded hover:bg-brand-crimson transition-colors">
                                            {{ $r->referral_code }}
                                            <svg class="w-3 h-3 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        </button>
                                        <button type="button"
                                                onclick="copyText('{{ $shareLink }}', this, 'Link copied!')"
                                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-gold border border-brand-gold/40 px-2.5 py-1 rounded hover:bg-brand-gold hover:text-white transition-colors">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 015.656 0l1.414 1.414a4 4 0 010 5.656l-3 3a4 4 0 01-5.656 0l-1.414-1.414m-2.828-2.828L6.586 13.586a4 4 0 010-5.656l3-3a4 4 0 015.656 0l1.414 1.414"/></svg>
                                            Copy Link
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="px-6 py-3 border-t border-gray-100 bg-gray-50/40">{{ $referrals->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div id="toastCopy" class="fixed bottom-6 right-6 bg-gray-900 text-white px-4 py-2.5 rounded-lg shadow-2xl text-sm font-semibold opacity-0 translate-y-2 pointer-events-none transition-all z-50">Copied!</div>

<script>
    function copyText(value, btn, msg) {
        (navigator.clipboard ? navigator.clipboard.writeText(value) : Promise.resolve()).finally(() => {
            const toast = document.getElementById('toastCopy');
            if (!toast) return;
            toast.textContent = msg || 'Copied!';
            toast.classList.remove('opacity-0', 'translate-y-2');
            toast.classList.add('opacity-100', 'translate-y-0');
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                toast.classList.remove('opacity-100', 'translate-y-0');
            }, 1400);
        });
    }
</script>
@endsection
