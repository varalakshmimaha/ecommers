@extends('layouts.admin')

@section('title', 'Payout Management')

@section('content')
<div class="container-fluid px-4 py-6 max-w-7xl">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-text-heading">Payout Management</h1>
        <p class="text-sm text-text-muted mt-1">Approve and pay commissions to affiliates, RMs and managers via their bank / UPI details.</p>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 mb-5 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5 text-sm">
            @foreach($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    {{-- Summary tiles --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:16px;padding:20px;">
            <div class="text-xs font-bold uppercase tracking-wider text-yellow-700 mb-1">Total Pending</div>
            <div class="text-3xl font-extrabold text-yellow-800">&#8377;{{ number_format($totals['pending'], 2) }}</div>
            <div class="text-xs text-yellow-600 mt-1">Awaiting admin approval</div>
        </div>
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:16px;padding:20px;">
            <div class="text-xs font-bold uppercase tracking-wider text-blue-700 mb-1">Total Approved</div>
            <div class="text-3xl font-extrabold text-blue-800">&#8377;{{ number_format($totals['approved'], 2) }}</div>
            <div class="text-xs text-blue-600 mt-1">Ready to pay out</div>
        </div>
    </div>

    {{-- Filter tabs --}}
    <div class="flex gap-2 mb-5">
        @foreach(['pending' => 'Pending', 'approved' => 'Approved (Ready to Pay)', 'all' => 'All'] as $val => $label)
            <a href="{{ request()->fullUrlWithQuery(['status' => $val]) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold border transition
                      {{ $statusFilter === $val ? 'bg-brand-gold text-white border-brand-gold' : 'bg-white text-text-muted border-gray-200 hover:border-brand-gold' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if($grouped->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-text-muted font-medium">No commissions found for this filter.</p>
        </div>
    @else
        <div class="flex flex-col gap-5">
            @foreach($grouped as $row)
                @php
                    $u       = $row['user'];
                    $profile = $row['profile'];
                    $roleBg  = ['affiliate' => '#fecaca', 'rm' => '#fed7aa', 'manager' => '#fde68a'][$row['role']] ?? '#e5e7eb';
                    $roleClr = ['affiliate' => '#991b1b', 'rm' => '#9a3412', 'manager' => '#92400e'][$row['role']] ?? '#374151';
                    $initial = strtoupper(mb_substr($u?->name ?? '?', 0, 1));
                    $hasBankDetails = $profile && ($profile->bank_name || $profile->upi_id);
                @endphp
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                    {{-- Person header --}}
                    <div class="flex items-center justify-between gap-4 p-5 border-b border-gray-50 flex-wrap">
                        <div class="flex items-center gap-3">
                            <div style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#dc2626);color:#fff;font-size:20px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                {{ $initial }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-bold text-text-heading">{{ $u?->name ?? '—' }}</span>
                                    <span style="background:{{ $roleBg }};color:{{ $roleClr }};" class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full">{{ $row['role'] }}</span>
                                </div>
                                <div class="text-xs text-text-muted mt-0.5">{{ $u?->mobile }} · {{ $u?->email }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 text-sm flex-wrap">
                            @if($row['pending_amt'] > 0)
                                <div class="text-center">
                                    <div class="text-xs text-yellow-700 font-semibold">Pending</div>
                                    <div class="text-lg font-extrabold text-yellow-800">&#8377;{{ number_format($row['pending_amt'], 2) }}</div>
                                    <div class="text-[10px] text-text-muted">{{ $row['pending_cnt'] }} entries</div>
                                </div>
                            @endif
                            @if($row['approved_amt'] > 0)
                                <div class="text-center">
                                    <div class="text-xs text-blue-700 font-semibold">Approved</div>
                                    <div class="text-lg font-extrabold text-blue-800">&#8377;{{ number_format($row['approved_amt'], 2) }}</div>
                                    <div class="text-[10px] text-text-muted">{{ $row['approved_cnt'] }} entries</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-0 divide-y md:divide-y-0 md:divide-x divide-gray-50">

                        {{-- Bank / UPI details --}}
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-3">
                                <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <span class="text-xs font-bold uppercase tracking-wider text-text-muted">Payment Details</span>
                            </div>
                            @if($hasBankDetails)
                                <dl class="text-sm space-y-1.5">
                                    @if($profile->upi_id)
                                        <div class="flex items-center gap-2">
                                            <dt class="w-24 text-text-muted text-xs">UPI ID</dt>
                                            <dd class="font-semibold text-green-700 font-mono">{{ $profile->upi_id }}</dd>
                                        </div>
                                    @endif
                                    @if($profile->bank_name)
                                        <div class="flex items-start gap-2">
                                            <dt class="w-24 text-text-muted text-xs flex-shrink-0">Bank</dt>
                                            <dd class="font-medium">{{ $profile->bank_name }}</dd>
                                        </div>
                                    @endif
                                    @if($profile->account_holder)
                                        <div class="flex gap-2">
                                            <dt class="w-24 text-text-muted text-xs flex-shrink-0">A/c Holder</dt>
                                            <dd class="font-medium">{{ $profile->account_holder }}</dd>
                                        </div>
                                    @endif
                                    @if($profile->account_number)
                                        <div class="flex gap-2">
                                            <dt class="w-24 text-text-muted text-xs flex-shrink-0">A/c Number</dt>
                                            <dd class="font-mono font-semibold tracking-wider">{{ $profile->account_number }}</dd>
                                        </div>
                                    @endif
                                    @if($profile->ifsc)
                                        <div class="flex gap-2">
                                            <dt class="w-24 text-text-muted text-xs flex-shrink-0">IFSC</dt>
                                            <dd class="font-mono font-semibold">{{ $profile->ifsc }}</dd>
                                        </div>
                                    @endif
                                    @if($profile->pan_number)
                                        <div class="flex gap-2">
                                            <dt class="w-24 text-text-muted text-xs flex-shrink-0">PAN</dt>
                                            <dd class="font-mono">{{ $profile->pan_number }}</dd>
                                        </div>
                                    @endif
                                </dl>
                            @else
                                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:12px;">
                                    <p class="text-xs text-red-700 font-medium">No bank or UPI details on file. Contact the user to update their payout information before proceeding.</p>
                                </div>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="p-5 flex flex-col gap-3">
                            <div class="flex items-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-xs font-bold uppercase tracking-wider text-text-muted">Actions</span>
                            </div>

                            {{-- Approve pending --}}
                            @if($row['pending_amt'] > 0)
                                <form action="{{ route('admin.payouts.approve', $u->id) }}" method="POST">
                                    @csrf
                                    <button class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold text-white transition"
                                            style="background:linear-gradient(135deg,#f59e0b,#d97706);">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Approve &#8377;{{ number_format($row['pending_amt'], 2) }} ({{ $row['pending_cnt'] }} entries)
                                    </button>
                                </form>
                            @endif

                            {{-- Mark as paid --}}
                            @if($row['approved_amt'] > 0)
                                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:14px;">
                                    <p class="text-xs font-bold text-green-700 mb-2">Transfer &#8377;{{ number_format($row['approved_amt'], 2) }} via {{ $profile?->upi_id ? 'UPI: '.$profile->upi_id : ($profile?->bank_name ? $profile->bank_name : 'bank/UPI') }} · then mark paid below</p>
                                    <form action="{{ route('admin.payouts.markPaid', $u->id) }}" method="POST" class="flex flex-col gap-2">
                                        @csrf
                                        <input type="text" name="payout_ref" required
                                               placeholder="UTR / Transaction ID *"
                                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400 focus:border-green-400">
                                        <input type="text" name="notes"
                                               placeholder="Notes (optional)"
                                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-400">
                                        <button class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold text-white transition"
                                                style="background:linear-gradient(135deg,#16a34a,#15803d);">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Mark as Paid
                                        </button>
                                    </form>
                                </div>
                            @endif

                            @if($row['pending_amt'] == 0 && $row['approved_amt'] == 0)
                                <p class="text-xs text-text-muted text-center py-4">Nothing actionable.</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
