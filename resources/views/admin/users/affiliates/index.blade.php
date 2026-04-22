@extends('layouts.admin')

@section('title', 'Affiliates')

@section('content')
<div class="container-fluid px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-text-heading">Affiliates</h1>
            <p class="text-text-muted mt-1">Approve referral partner applications and manage active affiliates.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4">{{ session('error') }}</div>
    @endif

    {{-- Status tabs --}}
    <div class="flex flex-wrap gap-2 mb-5">
        @php
            $tabs = [
                'pending'  => 'Pending ('.$counts['pending'].')',
                'approved' => 'Approved ('.$counts['approved'].')',
                'rejected' => 'Rejected ('.$counts['rejected'].')',
                'all'      => 'All',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.affiliates.index', ['status' => $key, 'search' => request('search')]) }}"
               class="px-4 py-2 rounded-lg font-medium text-sm border transition
                      {{ $status === $key ? 'bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white border-transparent' : 'bg-white text-text-heading border-gray-200 hover:border-brand-gold' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-100 p-4 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, mobile, email, code..."
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-gold">
            <button class="bg-brand-gold text-white px-5 py-2 rounded-lg font-semibold">Search</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Applicant</th>
                    <th class="px-4 py-3">Mobile</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">City</th>
                    <th class="px-4 py-3">Referral Code</th>
                    <th class="px-4 py-3">RM</th>
                    <th class="px-4 py-3">Earnings (5%)</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($affiliates as $a)
                    @php
                        $rows    = $earnings[$a->id] ?? collect();
                        $pending = (float) ($rows->firstWhere('status','pending')->total ?? 0);
                        $approved= (float) ($rows->firstWhere('status','approved')->total ?? 0);
                        $paid    = (float) ($rows->firstWhere('status','paid')->total ?? 0);
                        $lifetime= $pending + $approved + $paid;
                    @endphp
                    <tr class="border-t">
                        <td class="px-4 py-3">#{{ $a->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $a->name }}</td>
                        <td class="px-4 py-3">{{ $a->mobile }}</td>
                        <td class="px-4 py-3">{{ $a->email }}</td>
                        <td class="px-4 py-3">{{ $a->affiliateProfile?->city ?? '—' }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $a->referral_code ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $a->parent?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-text-heading">&#8377;{{ number_format($lifetime, 2) }}</div>
                            <div class="text-[10px] text-text-muted">
                                <span style="color:#b45309;">P &#8377;{{ number_format($pending,2) }}</span> ·
                                <span style="color:#15803d;">Pd &#8377;{{ number_format($paid,2) }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $badge = [
                                    'pending'  => 'bg-yellow-100 text-yellow-800',
                                    'approved' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                ][$a->affiliate_status] ?? 'bg-gray-100 text-gray-700';
                            @endphp
                            <span class="{{ $badge }} px-2 py-1 rounded text-xs font-semibold uppercase">{{ $a->affiliate_status }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.affiliates.show', $a) }}" class="text-blue-600 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-4 py-10 text-center text-text-muted">No applications in this view.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $affiliates->links() }}</div>
</div>
@endsection
