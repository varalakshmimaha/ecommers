@extends('layouts.admin')

@section('title', 'Affiliate Application')

@section('content')
<div class="container-fluid px-4 py-6 max-w-6xl">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.affiliates.index') }}" class="inline-flex items-center gap-1 text-sm text-text-muted hover:text-brand-gold mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to list
        </a>

        @php
            $statusStyle = [
                'pending'  => ['bg' => '#fef3c7', 'color' => '#92400e', 'dot' => '#f59e0b'],
                'approved' => ['bg' => '#dcfce7', 'color' => '#166534', 'dot' => '#16a34a'],
                'rejected' => ['bg' => '#fee2e2', 'color' => '#991b1b', 'dot' => '#dc2626'],
            ][$affiliate->affiliate_status] ?? ['bg' => '#f3f4f6', 'color' => '#374151', 'dot' => '#6b7280'];
            $initial = strtoupper(mb_substr($affiliate->name, 0, 1));
        @endphp

        <div style="background:linear-gradient(135deg,#fff 0%,#fafaf9 100%);border:1px solid #e5e7eb;border-radius:16px;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-4">
                    <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#dc2626);color:#fff;font-size:26px;font-weight:700;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(245,158,11,0.25);">
                        {{ $initial }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-text-heading leading-tight">{{ $affiliate->name }}</h1>
                        <p class="text-sm text-text-muted mt-1">
                            Application #{{ $affiliate->id }}
                            <span class="mx-1">•</span>
                            Submitted {{ $affiliate->created_at?->diffForHumans() }}
                        </p>
                    </div>
                </div>
                <span style="background:{{ $statusStyle['bg'] }};color:{{ $statusStyle['color'] }};" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                    <span style="width:8px;height:8px;border-radius:50%;background:{{ $statusStyle['dot'] }};display:inline-block;"></span>
                    {{ $affiliate->affiliate_status }}
                </span>
            </div>
        </div>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    {{-- Commission tiles --}}
    @php
        $rows = $earnings ?? collect();
        $getTotal = fn($s) => (float) ($rows->firstWhere('status', $s)->total ?? 0);
        $getCnt   = fn($s) => (int) ($rows->firstWhere('status', $s)->cnt ?? 0);
        $tiles = [
            'pending'  => ['label' => 'Pending',  'bg' => '#fffbeb', 'border' => '#fde68a', 'color' => '#b45309', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            'approved' => ['label' => 'Approved', 'bg' => '#eff6ff', 'border' => '#bfdbfe', 'color' => '#1d4ed8', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            'paid'     => ['label' => 'Paid',     'bg' => '#f0fdf4', 'border' => '#bbf7d0', 'color' => '#15803d', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            'reversed' => ['label' => 'Reversed', 'bg' => '#fef2f2', 'border' => '#fecaca', 'color' => '#b91c1c', 'icon' => 'M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6'],
        ];
    @endphp
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-text-heading">Commission Earnings</h3>
                <p class="text-xs text-text-muted mt-0.5">5% on each referred order</p>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($tiles as $s => $cfg)
                <div style="background:{{ $cfg['bg'] }};border:1px solid {{ $cfg['border'] }};border-radius:12px;padding:16px;">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] uppercase font-bold tracking-wider" style="color:{{ $cfg['color'] }};">{{ $cfg['label'] }}</span>
                        <svg class="w-4 h-4" style="color:{{ $cfg['color'] }};opacity:0.7;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $cfg['icon'] }}"/></svg>
                    </div>
                    <div class="text-2xl font-extrabold leading-tight" style="color:{{ $cfg['color'] }};">&#8377;{{ number_format($getTotal($s), 2) }}</div>
                    <div class="text-[11px] text-text-muted mt-1">{{ $getCnt($s) }} {{ Str::plural('entry', $getCnt($s)) }}</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Details grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        {{-- Personal --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-2 pb-3 mb-4 border-b border-gray-100">
                <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <h3 class="font-bold text-text-heading">Personal Details</h3>
            </div>
            <dl class="text-sm">
                @php
                    $personal = [
                        ['Name', $affiliate->name],
                        ['Mobile', $affiliate->mobile],
                        ['Email', $affiliate->email],
                        ['Address', $affiliate->affiliateProfile?->address],
                        ['City / State', ($affiliate->affiliateProfile?->city ?? '—') . ' / ' . ($affiliate->affiliateProfile?->state ?? '—')],
                        ['Pincode', $affiliate->affiliateProfile?->pincode],
                    ];
                @endphp
                @foreach($personal as [$k, $v])
                    <div class="flex py-2 border-b border-gray-50 last:border-b-0">
                        <dt class="w-32 text-text-muted">{{ $k }}</dt>
                        <dd class="flex-1 text-text-heading font-medium">{{ $v ?: '—' }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        {{-- Payout + KYC --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center gap-2 pb-3 mb-4 border-b border-gray-100">
                <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                <h3 class="font-bold text-text-heading">Payout &amp; KYC</h3>
            </div>
            <dl class="text-sm">
                @php
                    $payout = [
                        ['Bank', $affiliate->affiliateProfile?->bank_name],
                        ['A/c Holder', $affiliate->affiliateProfile?->account_holder],
                        ['A/c Number', $affiliate->affiliateProfile?->account_number],
                        ['IFSC', $affiliate->affiliateProfile?->ifsc],
                        ['UPI', $affiliate->affiliateProfile?->upi_id],
                        ['PAN', $affiliate->affiliateProfile?->pan_number],
                        ['Aadhaar last 4', $affiliate->affiliateProfile?->aadhaar_last4],
                    ];
                @endphp
                @foreach($payout as [$k, $v])
                    <div class="flex py-2 border-b border-gray-50">
                        <dt class="w-32 text-text-muted">{{ $k }}</dt>
                        <dd class="flex-1 text-text-heading font-medium">{{ $v ?: '—' }}</dd>
                    </div>
                @endforeach
                <div class="flex py-2 border-b border-gray-50">
                    <dt class="w-32 text-text-muted">KYC Doc</dt>
                    <dd class="flex-1">
                        @if($affiliate->affiliateProfile?->kyc_doc_path)
                            <a href="{{ asset('storage/'.$affiliate->affiliateProfile->kyc_doc_path) }}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 hover:underline font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                View document
                            </a>
                        @else <span class="text-text-muted">—</span> @endif
                    </dd>
                </div>
                <div class="flex items-center py-2">
                    <dt class="w-32 text-text-muted">KYC Verified</dt>
                    <dd class="flex-1 flex items-center gap-2">
                        @if($affiliate->affiliateProfile?->kyc_verified)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                Verified
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Not verified</span>
                        @endif
                        @if($affiliate->affiliateProfile)
                            <form action="{{ route('admin.affiliates.toggle-kyc', $affiliate) }}" method="POST" class="inline">
                                @csrf
                                <button class="text-xs text-blue-600 hover:underline">Toggle</button>
                            </form>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Action panel --}}
    @if($affiliate->affiliate_status === \App\Models\User::AFFILIATE_STATUS_PENDING)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Approve --}}
            <form action="{{ route('admin.affiliates.approve', $affiliate) }}" method="POST"
                  class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @csrf
                <div style="background:linear-gradient(135deg,#16a34a 0%,#15803d 100%);padding:16px 20px;color:#fff;">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <h3 class="font-bold">Approve Application</h3>
                    </div>
                </div>
                <div class="p-6">
                    @if($referredBy)
                        {{-- Referred by an affiliate --}}
                        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:12px 14px;margin-bottom:16px;">
                            <p class="text-xs font-bold uppercase tracking-wider text-blue-700 mb-2">Referral Chain Detected</p>
                            <div class="flex flex-col gap-1 text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="w-20 text-blue-500 text-xs">Referred by</span>
                                    <span class="font-semibold text-blue-900">{{ $referredBy->referrer->name }}</span>
                                    <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">Affiliate</span>
                                </div>
                                @if($autoRm)
                                <div class="flex items-center gap-2">
                                    <span class="w-20 text-blue-500 text-xs">RM</span>
                                    <span class="font-semibold text-blue-900">{{ $autoRm->name }}</span>
                                    <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">Auto-assigned</span>
                                </div>
                                @if($autoManager)
                                <div class="flex items-center gap-2">
                                    <span class="w-20 text-blue-500 text-xs">Manager</span>
                                    <span class="font-semibold text-blue-900">{{ $autoManager->name }}</span>
                                </div>
                                @endif
                                <p class="text-xs text-blue-600 mt-1">On approval, commission will be split: Affiliate 5% · RM 3% · Manager 2%</p>
                                @else
                                <p class="text-xs text-blue-600 mt-1">Referring affiliate has no RM — this affiliate will earn solo (5% only).</p>
                                @endif
                            </div>
                        </div>
                    @else
                        {{-- No referral --}}
                        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 14px;margin-bottom:16px;">
                            <p class="text-sm text-green-800 leading-relaxed">
                                <strong>Self-signup (no referral).</strong> Will earn commission solo — 5% only, no RM/Manager share.
                            </p>
                        </div>
                    @endif
                    <button type="submit"
                            style="background:linear-gradient(135deg,#16a34a,#15803d);"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg text-white font-semibold shadow-sm hover:shadow-md transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Approve &amp; Generate Referral Code
                    </button>
                </div>
            </form>

            {{-- Reject --}}
            <form action="{{ route('admin.affiliates.reject', $affiliate) }}" method="POST"
                  class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @csrf
                <div style="background:linear-gradient(135deg,#dc2626 0%,#b91c1c 100%);padding:16px 20px;color:#fff;">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <h3 class="font-bold">Reject Application</h3>
                    </div>
                </div>
                <div class="p-6">
                    <label class="block text-sm font-semibold mb-2 text-text-heading">Reason <span class="text-red-500">*</span></label>
                    <textarea name="reason" rows="3" required
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-400 focus:border-red-400 mb-4 text-sm"
                              placeholder="Explain why this application is being rejected..."></textarea>
                    <button class="w-full bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg font-semibold shadow-sm hover:shadow-md transition">
                        Reject Application
                    </button>
                </div>
            </form>
        </div>
    @elseif($affiliate->affiliate_status === \App\Models\User::AFFILIATE_STATUS_APPROVED)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div style="background:linear-gradient(135deg,#16a34a 0%,#15803d 100%);padding:16px 20px;color:#fff;">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <h3 class="font-bold">Application Approved</h3>
                </div>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-text-muted text-xs uppercase tracking-wider font-semibold mb-1">Referral Code</div>
                    <div class="font-mono font-bold text-lg text-text-heading">{{ $affiliate->referral_code }}</div>
                </div>
                <div>
                    <div class="text-text-muted text-xs uppercase tracking-wider font-semibold mb-1">Assigned RM</div>
                    <div class="font-medium text-text-heading">{{ $affiliate->parent?->name ?? 'Independent (affiliate-only commission)' }}</div>
                </div>
                <div class="md:col-span-2">
                    <div class="text-text-muted text-xs uppercase tracking-wider font-semibold mb-1">Referral Link</div>
                    <a href="{{ url('/?ref='.$affiliate->referral_code) }}" class="text-blue-600 hover:underline break-all font-mono text-xs">{{ url('/?ref='.$affiliate->referral_code) }}</a>
                </div>
                <div>
                    <div class="text-text-muted text-xs uppercase tracking-wider font-semibold mb-1">Approved At</div>
                    <div class="font-medium text-text-heading">{{ $affiliate->approved_at?->format('d M Y, H:i') }}</div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div style="background:linear-gradient(135deg,#dc2626 0%,#b91c1c 100%);padding:16px 20px;color:#fff;">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <h3 class="font-bold">Application Rejected</h3>
                </div>
            </div>
            @if($affiliate->affiliateProfile?->rejection_reason)
                <div class="p-6 text-sm">
                    <div class="text-text-muted text-xs uppercase tracking-wider font-semibold mb-1">Reason</div>
                    <p class="text-text-heading">{{ $affiliate->affiliateProfile->rejection_reason }}</p>
                </div>
            @endif
        </div>
    @endif

</div>
@endsection
