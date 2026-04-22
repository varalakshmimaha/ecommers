@extends('layouts.admin')

@section('title', 'User Profile')

@section('content')
<div class="container-fluid px-4 py-6 max-w-5xl">

    <a href="{{ route('admin.hierarchy.index') }}" class="text-sm text-text-muted hover:text-brand-gold">← Back to hierarchy</a>

    <div class="flex items-center gap-3 mt-2 mb-6">
        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson flex items-center justify-center text-white font-bold text-xl">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div>
            <h1 class="text-2xl font-bold text-text-heading">{{ $user->name }}</h1>
            <div class="flex items-center gap-2 mt-1">
                <span class="bg-brand-gold text-white text-xs px-2 py-0.5 rounded uppercase font-semibold">{{ $user->role }}</span>
                @if($user->referral_code)
                    <span class="text-xs font-mono bg-gray-200 px-2 py-0.5 rounded">{{ $user->referral_code }}</span>
                @endif
                @if($user->parent)
                    <span class="text-xs text-text-muted">Under: {{ $user->parent->name }} ({{ $user->parent->role }})</span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="font-semibold text-text-heading mb-3 pb-2 border-b">Contact</h3>
            <dl class="text-sm space-y-2">
                <div class="flex"><dt class="w-32 text-text-muted">Mobile</dt><dd>{{ $user->mobile ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">Email</dt><dd>{{ $user->email ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">Address</dt><dd>{{ $user->affiliateProfile?->address ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">City / State</dt><dd>{{ $user->affiliateProfile?->city ?? '—' }} / {{ $user->affiliateProfile?->state ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">Created</dt><dd>{{ $user->created_at?->format('d M Y') }}</dd></div>
            </dl>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="font-semibold text-text-heading mb-3 pb-2 border-b">Bank / Payout</h3>
            <dl class="text-sm space-y-2">
                <div class="flex"><dt class="w-32 text-text-muted">Bank</dt><dd>{{ $user->affiliateProfile?->bank_name ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">A/c Holder</dt><dd>{{ $user->affiliateProfile?->account_holder ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">A/c Number</dt><dd>{{ $user->affiliateProfile?->account_number ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">IFSC</dt><dd>{{ $user->affiliateProfile?->ifsc ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">UPI</dt><dd>{{ $user->affiliateProfile?->upi_id ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">PAN</dt><dd>{{ $user->affiliateProfile?->pan_number ?? '—' }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <h3 class="font-semibold text-text-heading mb-3 pb-2 border-b">Earnings Summary</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach(['pending' => 'yellow', 'approved' => 'blue', 'paid' => 'green', 'reversed' => 'red'] as $status => $color)
                <div class="bg-{{ $color }}-50 border border-{{ $color }}-200 rounded-lg p-4">
                    <div class="text-xs uppercase text-{{ $color }}-700 font-semibold">{{ $status }}</div>
                    <div class="text-2xl font-bold text-text-heading mt-1">₹{{ number_format((float) ($earnings[$status]->total ?? 0), 2) }}</div>
                    <div class="text-xs text-text-muted">{{ $earnings[$status]->cnt ?? 0 }} entries</div>
                </div>
            @endforeach
        </div>
    </div>

    @if($user->role === \App\Models\User::ROLE_AFFILIATE)
        <div class="bg-white rounded-xl shadow p-5 mb-6">
            <h3 class="font-semibold text-text-heading mb-3 pb-2 border-b flex items-center justify-between">
                <span>Referred Customers ({{ $referredCustomers->count() }})</span>
                <span class="text-xs text-text-muted font-normal">Source: manual = added from affiliate portal · link = signed up via referral link</span>
            </h3>
            @if($referredCustomers->isEmpty())
                <p class="text-sm text-text-muted italic py-4 text-center">This affiliate has not referred any customers yet.</p>
            @else
                <table class="w-full text-sm">
                    <thead class="text-left text-text-muted text-xs uppercase">
                        <tr>
                            <th class="py-2">Customer</th>
                            <th class="py-2">Mobile</th>
                            <th class="py-2">Email</th>
                            <th class="py-2">Referral Code</th>
                            <th class="py-2">Source</th>
                            <th class="py-2">Added</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($referredCustomers as $r)
                            <tr class="border-t">
                                <td class="py-2 font-medium">{{ $r->referred->name ?? '—' }}</td>
                                <td class="py-2">{{ $r->referred->mobile ?? '—' }}</td>
                                <td class="py-2">{{ $r->referred->email ?? '—' }}</td>
                                <td class="py-2"><span class="font-mono text-xs bg-gray-900 text-white px-2 py-0.5 rounded">{{ $r->referral_code }}</span></td>
                                <td class="py-2">
                                    @if($r->source === 'manual_code')
                                        <span class="text-[10px] bg-brand-gold/10 text-brand-gold px-2 py-0.5 rounded-full font-bold uppercase tracking-wider border border-brand-gold/20">Manual</span>
                                    @else
                                        <span class="text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-bold uppercase tracking-wider border border-blue-200">Link</span>
                                    @endif
                                </td>
                                <td class="py-2 text-text-muted">{{ $r->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endif

    @if($user->children->isNotEmpty())
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="font-semibold text-text-heading mb-3 pb-2 border-b">
                Direct Reports ({{ $user->children->count() }})
            </h3>
            <table class="w-full text-sm">
                <thead class="text-left text-text-muted text-xs uppercase">
                    <tr>
                        <th class="py-2">Name</th>
                        <th class="py-2">Role</th>
                        <th class="py-2">Mobile</th>
                        <th class="py-2">Code</th>
                        <th class="py-2 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($user->children as $child)
                        <tr class="border-t">
                            <td class="py-2">{{ $child->name }}</td>
                            <td class="py-2 uppercase text-xs">{{ $child->role }}</td>
                            <td class="py-2">{{ $child->mobile }}</td>
                            <td class="py-2 font-mono text-xs">{{ $child->referral_code ?? '—' }}</td>
                            <td class="py-2 text-right">
                                <a href="{{ route('admin.hierarchy.show', $child) }}" class="text-blue-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
