@extends('layouts.admin')

@section('title', 'User Hierarchy')

@section('content')
<div class="container-fluid px-4 md:px-6 py-6 bg-gradient-to-br from-gray-50 via-white to-gray-50 min-h-full">

    @php
        $totalFor = function ($userId, $status) use ($earnings) {
            if (!isset($earnings[$userId])) return 0;
            $row = $earnings[$userId]->firstWhere('status', $status);
            return $row ? (float) $row->total : 0;
        };
        $lifetimeFor = function ($userId) use ($earnings) {
            if (!isset($earnings[$userId])) return 0;
            return $earnings[$userId]->where('status', '!=', 'reversed')->sum(fn($r) => (float) $r->total);
        };
    @endphp

    {{-- Hero --}}
    <div class="relative rounded-2xl mb-6 p-6 md:p-8"
         style="background:linear-gradient(90deg,#1c1917 0%,#27272a 50%,#292524 100%);box-shadow:0 10px 30px rgba(0,0,0,0.15);overflow:hidden;">
        <div style="position:absolute;right:-64px;top:-64px;width:256px;height:256px;border-radius:9999px;background:radial-gradient(circle,rgba(245,158,11,0.25) 0%,rgba(220,38,38,0.15) 60%,transparent 100%);filter:blur(40px);"></div>
        <div style="position:absolute;left:-40px;bottom:-40px;width:192px;height:192px;border-radius:9999px;background:rgba(245,158,11,0.18);filter:blur(40px);"></div>

        <div style="position:relative;z-index:1;">
            <div style="display:inline-flex;align-items:center;gap:8px;padding:4px 12px;border-radius:9999px;background:rgba(255,255,255,0.12);color:#fff;font-size:11px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;margin-bottom:12px;">
                <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Partner Network
            </div>
            <h1 style="color:#fff;font-size:32px;font-weight:700;line-height:1.1;letter-spacing:-0.02em;margin:0;">User Hierarchy</h1>
            <p style="color:rgba(255,255,255,0.75);margin:8px 0 0;font-size:14px;max-width:640px;">Live tree of your Managers &rarr; Relationship Managers &rarr; Affiliates with commission rollup.</p>
        </div>
    </div>

    {{-- Quick-nav cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('admin.managers.index') }}"
           class="group relative bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 hover:border-brand-gold/40 transition-all overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-gold to-brand-amber"></div>
            <div class="flex items-start justify-between mb-3">
                <div class="p-2.5 rounded-xl bg-brand-gold/10 text-brand-gold group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87m-3-3A4 4 0 108 5a4 4 0 008 6zm-6 6v-2a4 4 0 014-4h2a4 4 0 014 4v2"/></svg>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-brand-gold group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </div>
            <p class="text-xs text-text-muted uppercase tracking-wider font-semibold">Managers</p>
            <p class="text-3xl font-bold text-text-heading mt-1">{{ $counts['managers'] }}</p>
            <p class="text-[11px] text-text-muted mt-1">Manage →</p>
        </a>

        <a href="{{ route('admin.rms.index') }}"
           class="group relative bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 hover:border-brand-amber/40 transition-all overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-amber to-orange-500"></div>
            <div class="flex items-start justify-between mb-3">
                <div class="p-2.5 rounded-xl bg-brand-amber/10 text-brand-amber group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-brand-amber group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </div>
            <p class="text-xs text-text-muted uppercase tracking-wider font-semibold">Relationship Managers</p>
            <p class="text-3xl font-bold text-text-heading mt-1">{{ $counts['rms'] }}</p>
            <p class="text-[11px] text-text-muted mt-1">Manage →</p>
        </a>

        <a href="{{ route('admin.affiliates.index') }}"
           class="group relative bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-0.5 hover:border-brand-crimson/40 transition-all overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-crimson to-red-500"></div>
            <div class="flex items-start justify-between mb-3">
                <div class="p-2.5 rounded-xl bg-brand-crimson/10 text-brand-crimson group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 015.656 0l1.414 1.414a4 4 0 010 5.656l-3 3a4 4 0 01-5.656 0l-1.414-1.414m-2.828-2.828L6.586 13.586a4 4 0 010-5.656l3-3a4 4 0 015.656 0l1.414 1.414"/></svg>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-brand-crimson group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </div>
            <p class="text-xs text-text-muted uppercase tracking-wider font-semibold">Affiliates</p>
            <p class="text-3xl font-bold text-text-heading mt-1">{{ $counts['affiliates'] }}</p>
            <p class="text-[11px] text-text-muted mt-1">Manage →</p>
        </a>

        <a href="{{ route('admin.commission-settings.index') }}"
           class="group relative bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-5 shadow-sm border border-emerald-100 hover:shadow-lg hover:-translate-y-0.5 hover:border-emerald-300 transition-all overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
            <div class="flex items-start justify-between mb-3">
                <div class="p-2.5 rounded-xl bg-emerald-500/10 text-emerald-600 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <svg class="w-4 h-4 text-emerald-300 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </div>
            <p class="text-xs text-emerald-700 uppercase tracking-wider font-semibold">Commission Settings</p>
            <div class="flex items-center gap-1 mt-2 text-sm">
                <span class="px-1.5 py-0.5 bg-white rounded border border-brand-crimson/20 text-brand-crimson font-bold text-xs">5%</span>
                <span class="text-gray-400">·</span>
                <span class="px-1.5 py-0.5 bg-white rounded border border-brand-amber/20 text-brand-amber font-bold text-xs">3%</span>
                <span class="text-gray-400">·</span>
                <span class="px-1.5 py-0.5 bg-white rounded border border-brand-gold/20 text-brand-gold font-bold text-xs">2%</span>
            </div>
            <p class="text-[11px] text-emerald-600/80 mt-1">Configure →</p>
        </a>
    </div>

    {{-- Role-wise earnings overview --}}
    @php
        $rt = $roleTotals ?? collect();
        $mgrRow = $rt->get('manager');
        $rmRow  = $rt->get('rm');
        $affRow = $rt->get('affiliate');
        $endStats = $endUserStats ?? ['count' => 0, 'order_vol' => 0, 'orders' => 0];
        $roleCards = [
            [
                'label'   => 'Managers Earned',
                'pct'     => '2%',
                'amount'  => (float) ($mgrRow->lifetime ?? 0),
                'pending' => (float) ($mgrRow->pending ?? 0),
                'paid'    => (float) ($mgrRow->paid ?? 0),
                'orders'  => (int) ($mgrRow->orders ?? 0),
                'from'    => '#fef3c7', 'to' => '#fde68a',
                'border'  => '#f59e0b', 'text' => '#92400e',
                'icon'    => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m9-7a4 4 0 11-8 0 4 4 0 018 0z',
            ],
            [
                'label'   => 'RMs Earned',
                'pct'     => '3%',
                'amount'  => (float) ($rmRow->lifetime ?? 0),
                'pending' => (float) ($rmRow->pending ?? 0),
                'paid'    => (float) ($rmRow->paid ?? 0),
                'orders'  => (int) ($rmRow->orders ?? 0),
                'from'    => '#fed7aa', 'to' => '#fdba74',
                'border'  => '#ea580c', 'text' => '#9a3412',
                'icon'    => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            ],
            [
                'label'   => 'Affiliates Earned',
                'pct'     => '5%',
                'amount'  => (float) ($affRow->lifetime ?? 0),
                'pending' => (float) ($affRow->pending ?? 0),
                'paid'    => (float) ($affRow->paid ?? 0),
                'orders'  => (int) ($affRow->orders ?? 0),
                'from'    => '#fecaca', 'to' => '#fca5a5',
                'border'  => '#dc2626', 'text' => '#991b1b',
                'icon'    => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1',
            ],
        ];
    @endphp
    <div class="mb-8">
        <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
            <h2 class="text-lg font-bold text-text-heading">Commission Earnings &mdash; Network Rollup</h2>
            <span class="text-xs text-text-muted">Lifetime totals paid out per tier</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($roleCards as $card)
                <div style="background:#fff;border:1px solid #e5e7eb;border-top:4px solid {{ $card['border'] }};border-radius:16px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                        <div style="width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;background-color:{{ $card['from'] }};color:{{ $card['text'] }};">
                            <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/></svg>
                        </div>
                        <span style="padding:3px 10px;border-radius:9999px;font-size:11px;font-weight:700;background-color:{{ $card['border'] }};color:#fff;">{{ $card['pct'] }}</span>
                    </div>
                    <p style="font-size:11px;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;color:#6b7280;margin:0;">{{ $card['label'] }}</p>
                    <p style="font-size:26px;font-weight:800;color:{{ $card['text'] }};margin:4px 0 0;line-height:1.1;word-break:break-word;">&#8377;{{ number_format($card['amount'], 2) }}</p>
                    <div style="display:flex;flex-wrap:wrap;gap:4px 10px;margin-top:10px;font-size:11px;color:#4b5563;">
                        <span><span style="color:#b45309;font-weight:600;">Pending</span> &#8377;{{ number_format($card['pending'], 2) }}</span>
                        <span><span style="color:#15803d;font-weight:600;">Paid</span> &#8377;{{ number_format($card['paid'], 2) }}</span>
                    </div>
                    <p style="font-size:11px;color:#9ca3af;margin:6px 0 0;">{{ $card['orders'] }} order(s)</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Tree --}}
    @if($managers->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-brand-gold/20 to-brand-crimson/20 flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a4 4 0 00-3-3.87m-3-3A4 4 0 108 5a4 4 0 008 6zm-6 6v-2a4 4 0 014-4h2a4 4 0 014 4v2"/></svg>
            </div>
            <h3 class="text-lg font-bold text-text-heading mb-1">No managers yet</h3>
            <p class="text-text-muted text-sm mb-4">Start building your partner network by creating your first manager.</p>
            <a href="{{ route('admin.managers.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-6 py-2.5 rounded-xl font-semibold hover:shadow-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Add Manager
            </a>
        </div>
    @endif

    <div class="space-y-5">
        @foreach($managers as $manager)
            @php
                $rmCount = $manager->children->count();
                $aggAffiliates = $manager->children->sum(fn($rm) => $rm->children->count());
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all">
                {{-- Manager header --}}
                <details open class="group">
                    <summary class="list-none cursor-pointer">
                        <div class="relative bg-gradient-to-r from-brand-gold/5 via-brand-amber/5 to-brand-crimson/5 border-b border-gray-100 px-5 py-4">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-brand-gold via-brand-amber to-brand-crimson"></div>
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-4 min-w-0 flex-1">
                                    <div class="relative shrink-0">
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-gold via-brand-amber to-brand-crimson flex items-center justify-center text-white font-bold text-lg shadow-md ring-2 ring-white">
                                            {{ strtoupper(substr($manager->name, 0, 1)) }}
                                        </div>
                                        <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-white flex items-center justify-center shadow">
                                            <svg class="w-2.5 h-2.5 text-brand-gold" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2l2.4 5.6L18 8l-4.2 4.1L15 18l-5-3-5 3 1.2-5.9L2 8l5.6-.4L10 2z"/></svg>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-bold text-text-heading text-lg">{{ $manager->name }}</span>
                                            <span class="inline-flex items-center gap-1 bg-gradient-to-r from-brand-gold to-brand-amber text-white text-[10px] px-2 py-0.5 rounded-full uppercase font-bold tracking-wider">
                                                <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2l2.4 5.6L18 8l-4.2 4.1L15 18l-5-3-5 3 1.2-5.9L2 8l5.6-.4L10 2z"/></svg>
                                                Manager
                                            </span>
                                            <span class="inline-flex items-center gap-1 text-[11px] text-text-muted bg-gray-100 px-2 py-0.5 rounded-full">
                                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87m-3-3A4 4 0 108 5a4 4 0 008 6z"/></svg>
                                                {{ $rmCount }} RM · {{ $aggAffiliates }} affiliates
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-3 mt-1 text-xs text-text-muted flex-wrap">
                                            <span class="inline-flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>{{ $manager->mobile }}</span>
                                            <span class="inline-flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>{{ $manager->email ?? '—' }}</span>
                                            @if($manager->affiliateProfile?->bank_name)
                                                <span class="inline-flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11m16-11v11M8 14v3m4-3v3m4-3v3"/></svg>{{ $manager->affiliateProfile->bank_name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <div class="text-right hidden sm:block">
                                        <div class="text-[10px] text-text-muted uppercase tracking-wider font-semibold">Lifetime</div>
                                        <div class="text-lg font-bold text-emerald-600">₹{{ number_format($lifetimeFor($manager->id), 2) }}</div>
                                        @if($totalFor($manager->id, 'pending') > 0)
                                            <div class="text-[11px] text-amber-600">Pending ₹{{ number_format($totalFor($manager->id, 'pending'), 2) }}</div>
                                        @endif
                                    </div>
                                    <a href="{{ route('admin.hierarchy.show', $manager) }}"
                                       class="inline-flex items-center gap-1 bg-white text-text-heading border border-gray-200 hover:border-brand-gold hover:text-brand-gold px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                                        View
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <svg class="w-5 h-5 text-text-muted transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>
                    </summary>

                    {{-- RMs and their Affiliates --}}
                    <div class="divide-y divide-gray-100">
                        @if($manager->children->isEmpty())
                            <div class="px-6 py-6 text-center text-sm text-text-muted">
                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                No RMs under this manager yet.
                            </div>
                        @endif

                        @foreach($manager->children as $rm)
                            @php $aCount = $rm->children->count(); @endphp
                            <details open class="group/rm">
                                <summary class="list-none cursor-pointer">
                                    <div class="relative pl-8 pr-5 py-3 hover:bg-gray-50/70 transition-colors">
                                        {{-- Tree rail --}}
                                        <span class="absolute left-4 top-0 bottom-0 w-px bg-gradient-to-b from-brand-amber/40 via-brand-amber/20 to-transparent"></span>
                                        <span class="absolute left-4 top-1/2 w-5 h-px bg-brand-amber/30"></span>
                                        <div class="flex items-center justify-between gap-4">
                                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-brand-amber/20 to-brand-amber/5 flex items-center justify-center text-brand-amber font-bold text-sm border border-brand-amber/20 shrink-0">
                                                    {{ strtoupper(substr($rm->name, 0, 1)) }}
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <span class="font-semibold text-text-heading">{{ $rm->name }}</span>
                                                        <span class="bg-brand-amber/10 text-brand-amber text-[10px] px-2 py-0.5 rounded-full uppercase font-bold tracking-wider border border-brand-amber/20">RM</span>
                                                        <span class="text-[11px] text-text-muted bg-gray-100 px-2 py-0.5 rounded-full">{{ $aCount }} affiliate{{ $aCount === 1 ? '' : 's' }}</span>
                                                    </div>
                                                    <div class="text-xs text-text-muted mt-0.5 flex items-center gap-2 flex-wrap">
                                                        <span>{{ $rm->mobile }}</span>
                                                        @if($rm->email) <span>·</span><span>{{ $rm->email }}</span> @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3 shrink-0">
                                                <div class="text-right hidden sm:block">
                                                    <div class="text-[10px] text-text-muted uppercase tracking-wider font-semibold">Lifetime</div>
                                                    <div class="text-sm font-bold text-emerald-600">₹{{ number_format($lifetimeFor($rm->id), 2) }}</div>
                                                </div>
                                                <a href="{{ route('admin.hierarchy.show', $rm) }}"
                                                   class="text-xs font-semibold text-brand-amber hover:text-brand-crimson transition-colors inline-flex items-center gap-1">
                                                    View
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                                @if($rm->children->count())
                                                    <svg class="w-4 h-4 text-text-muted transition-transform group-open/rm:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </summary>

                                {{-- Affiliates under RM --}}
                                @foreach($rm->children as $agt)
                                    <div class="relative pl-16 pr-5 py-2.5 bg-gray-50/40 hover:bg-gray-50 transition-colors border-t border-gray-100/60">
                                        {{-- tree rails --}}
                                        <span class="absolute left-4 top-0 bottom-0 w-px bg-brand-amber/20"></span>
                                        <span class="absolute left-10 top-0 bottom-1/2 w-px bg-brand-crimson/30"></span>
                                        <span class="absolute left-10 top-1/2 w-5 h-px bg-brand-crimson/30"></span>

                                        <div class="flex items-center justify-between gap-4">
                                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-crimson/20 to-brand-crimson/5 flex items-center justify-center text-brand-crimson font-bold text-xs border border-brand-crimson/20 shrink-0">
                                                    {{ strtoupper(substr($agt->name, 0, 1)) }}
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <span class="text-sm font-semibold text-text-heading">{{ $agt->name }}</span>
                                                        <span class="bg-brand-crimson/10 text-brand-crimson text-[10px] px-2 py-0.5 rounded-full uppercase font-bold tracking-wider border border-brand-crimson/20">Affiliate</span>
                                                        @if($agt->referral_code)
                                                            <button type="button" onclick="copyCode('{{ $agt->referral_code }}', this)"
                                                                class="group/code inline-flex items-center gap-1 text-[10px] font-mono bg-gray-900 text-white px-2 py-0.5 rounded hover:bg-brand-crimson transition-colors">
                                                                {{ $agt->referral_code }}
                                                                <svg class="w-2.5 h-2.5 opacity-60 group-hover/code:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                            </button>
                                                        @endif
                                                        @php
                                                            $statusClass = match($agt->affiliate_status) {
                                                                'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                                'pending'  => 'bg-amber-50 text-amber-700 border-amber-200',
                                                                'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                                                default    => 'bg-gray-50 text-gray-600 border-gray-200',
                                                            };
                                                        @endphp
                                                        <span class="inline-flex items-center gap-1 text-[10px] px-2 py-0.5 rounded-full uppercase font-bold tracking-wider border {{ $statusClass }}">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                            {{ $agt->affiliate_status }}
                                                        </span>
                                                    </div>
                                                    <div class="text-[11px] text-text-muted mt-0.5">{{ $agt->mobile }}@if($agt->email) · {{ $agt->email }}@endif</div>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-3 shrink-0">
                                                <div class="text-right hidden sm:block">
                                                    <div class="text-[10px] text-text-muted uppercase tracking-wider font-semibold">Lifetime</div>
                                                    <div class="text-sm font-bold text-emerald-600">₹{{ number_format($lifetimeFor($agt->id), 2) }}</div>
                                                </div>
                                                <a href="{{ route('admin.hierarchy.show', $agt) }}"
                                                   class="text-[11px] font-semibold text-brand-crimson hover:underline inline-flex items-center gap-1">
                                                    View
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                @if($rm->children->isEmpty())
                                    <div class="pl-16 pr-5 py-3 bg-gray-50/30 text-xs text-text-muted italic border-t border-gray-100/60">
                                        No affiliates under this RM yet.
                                    </div>
                                @endif
                            </details>
                        @endforeach
                    </div>
                </details>
            </div>
        @endforeach
    </div>
</div>

<div id="toastMsg" class="fixed bottom-6 right-6 bg-gray-900 text-white px-4 py-2.5 rounded-lg shadow-2xl text-sm font-semibold opacity-0 translate-y-2 pointer-events-none transition-all z-50">
    Copied!
</div>

<script>
    function copyCode(code, btn) {
        (navigator.clipboard ? navigator.clipboard.writeText(code) : Promise.resolve()).finally(() => {
            const toast = document.getElementById('toastMsg');
            if (toast) {
                toast.textContent = 'Copied ' + code;
                toast.classList.remove('opacity-0', 'translate-y-2');
                toast.classList.add('opacity-100', 'translate-y-0');
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    toast.classList.remove('opacity-100', 'translate-y-0');
                }, 1400);
            }
        });
    }
</script>
@endsection
