@extends('layouts.admin')

@section('title', 'Relationship Manager')

@section('content')
<div class="container-fluid px-4 py-6 max-w-5xl">

    <a href="{{ route('admin.rms.index') }}" class="text-sm text-text-muted hover:text-brand-gold">&larr; Back to list</a>

    <div class="flex flex-wrap items-center gap-3 mt-2 mb-6">
        <div class="w-14 h-14 rounded-full bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson flex items-center justify-center text-white font-bold text-2xl">
            {{ strtoupper(substr($rm->name, 0, 1)) }}
        </div>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-text-heading">{{ $rm->name }}</h1>
            <div class="flex items-center gap-2 mt-1 flex-wrap">
                <span class="text-xs font-bold uppercase tracking-wider px-2 py-0.5 rounded" style="background:#fef3c7;color:#92400e;">RM</span>
                @if($rm->parent)
                    <span class="text-xs text-text-muted">Under Manager: <span class="font-semibold text-text-heading">{{ $rm->parent->name }}</span></span>
                @endif
                <span class="text-xs text-text-muted">&middot; {{ $rm->children->count() }} affiliate(s)</span>
            </div>
        </div>
        <a href="{{ route('admin.rms.edit', $rm) }}"
           style="background-color:#2563eb;color:#fff;"
           class="px-4 py-2 rounded-lg font-semibold text-sm">Edit RM</a>
    </div>

    {{-- Contact / Bank --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="font-semibold text-text-heading mb-3 pb-2 border-b">Contact</h3>
            <dl class="text-sm space-y-2">
                <div class="flex"><dt class="w-32 text-text-muted">Mobile</dt><dd>{{ $rm->mobile ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">Email</dt><dd>{{ $rm->email ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">Manager</dt><dd>{{ $rm->parent?->name ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">Created</dt><dd>{{ $rm->created_at?->format('d M Y') }}</dd></div>
            </dl>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="font-semibold text-text-heading mb-3 pb-2 border-b">Bank / Payout</h3>
            <dl class="text-sm space-y-2">
                <div class="flex"><dt class="w-32 text-text-muted">Bank</dt><dd>{{ $rm->affiliateProfile?->bank_name ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">A/c Holder</dt><dd>{{ $rm->affiliateProfile?->account_holder ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">A/c Number</dt><dd>{{ $rm->affiliateProfile?->account_number ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">IFSC</dt><dd>{{ $rm->affiliateProfile?->ifsc ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">UPI</dt><dd>{{ $rm->affiliateProfile?->upi_id ?? '—' }}</dd></div>
                <div class="flex"><dt class="w-32 text-text-muted">PAN</dt><dd>{{ $rm->affiliateProfile?->pan_number ?? '—' }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- Earnings --}}
    @php
        $tiles = [
            'pending'  => ['label' => 'Pending',  'bg' => '#fef3c7', 'border' => '#fde68a', 'color' => '#92400e'],
            'approved' => ['label' => 'Approved', 'bg' => '#dbeafe', 'border' => '#bfdbfe', 'color' => '#1e40af'],
            'paid'     => ['label' => 'Paid',     'bg' => '#dcfce7', 'border' => '#bbf7d0', 'color' => '#166534'],
            'reversed' => ['label' => 'Reversed', 'bg' => '#fee2e2', 'border' => '#fecaca', 'color' => '#991b1b'],
        ];
    @endphp
    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <h3 class="font-semibold text-text-heading mb-3 pb-2 border-b">Commission Earnings (3% override on each affiliate order)</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach($tiles as $s => $cfg)
                <div style="background-color:{{ $cfg['bg'] }};border:1px solid {{ $cfg['border'] }};" class="rounded-lg p-3">
                    <div class="text-[11px] uppercase font-semibold tracking-wider" style="color:{{ $cfg['color'] }};">{{ $cfg['label'] }}</div>
                    <div class="text-xl font-bold mt-1" style="color:{{ $cfg['color'] }};">&#8377;{{ number_format((float) ($earnings[$s]->total ?? 0), 2) }}</div>
                    <div class="text-[10px] text-text-muted">{{ (int) ($earnings[$s]->cnt ?? 0) }} entries</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Affiliates under this RM --}}
    <div class="bg-white rounded-xl shadow p-5">
        <h3 class="font-semibold text-text-heading mb-3 pb-2 border-b flex items-center justify-between">
            <span>Affiliates under {{ $rm->name }} ({{ $rm->children->count() }})</span>
        </h3>
        @if($rm->children->isEmpty())
            <p class="text-sm text-text-muted italic py-6 text-center">No affiliates assigned to this RM yet.</p>
        @else
            <table class="w-full text-sm">
                <thead class="text-left text-text-muted text-xs uppercase">
                    <tr>
                        <th class="py-2">Name</th>
                        <th class="py-2">Mobile</th>
                        <th class="py-2">Email</th>
                        <th class="py-2">Code</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Lifetime</th>
                        <th class="py-2 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rm->children as $aff)
                        @php
                            $rows = $affiliateEarnings[$aff->id] ?? collect();
                            $life = $rows->where('status','!=','reversed')->sum(fn($r) => (float) $r->total);
                            $badge = [
                                'pending'  => 'bg-yellow-100 text-yellow-800',
                                'approved' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                            ][$aff->affiliate_status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <tr class="border-t">
                            <td class="py-2 font-medium">{{ $aff->name }}</td>
                            <td class="py-2">{{ $aff->mobile }}</td>
                            <td class="py-2">{{ $aff->email }}</td>
                            <td class="py-2 font-mono text-xs">{{ $aff->referral_code ?? '—' }}</td>
                            <td class="py-2"><span class="{{ $badge }} px-2 py-0.5 rounded text-[10px] font-semibold uppercase">{{ $aff->affiliate_status }}</span></td>
                            <td class="py-2 font-semibold">&#8377;{{ number_format($life, 2) }}</td>
                            <td class="py-2 text-right">
                                <a href="{{ route('admin.affiliates.show', $aff) }}" class="text-blue-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
