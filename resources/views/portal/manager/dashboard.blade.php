@extends('layouts.portal')

@section('title', 'Manager Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-text-heading">Welcome, {{ $manager->name }}</h1>
    <p class="text-text-muted">Here's your team at a glance.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-brand-gold">
        <p class="text-text-muted text-sm">My RMs</p>
        <p class="text-3xl font-bold text-text-heading">{{ $rms->count() }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-brand-amber">
        <p class="text-text-muted text-sm">Affiliates under me</p>
        <p class="text-3xl font-bold text-text-heading">{{ $affiliateCount }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-500">
        <p class="text-text-muted text-sm">My Lifetime Earnings</p>
        <p class="text-2xl font-bold text-text-heading">₹{{ number_format($summary['lifetime'], 2) }}</p>
        <p class="text-xs text-text-muted mt-1">Pending ₹{{ number_format($summary['pending'], 2) }} · Paid ₹{{ number_format($summary['paid'], 2) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-500">
        <p class="text-text-muted text-sm">Team Earnings (all-time)</p>
        <p class="text-2xl font-bold text-text-heading">₹{{ number_format((float) $teamEarnings, 2) }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-5">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold text-text-heading">My Relationship Managers</h2>
        <a href="{{ route('manager.rms.create') }}" class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Add RM</a>
    </div>

    @if($rms->isEmpty())
        <p class="text-text-muted text-center py-8">No RMs yet. Add one to start building your team.</p>
    @else
        <table class="w-full text-sm">
            <thead class="text-left text-text-muted text-xs uppercase">
                <tr>
                    <th class="py-2">Name</th>
                    <th class="py-2">Mobile</th>
                    <th class="py-2">Email</th>
                    <th class="py-2">Affiliates</th>
                    <th class="py-2 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rms as $rm)
                    <tr class="border-t">
                        <td class="py-2 font-medium">{{ $rm->name }}</td>
                        <td class="py-2">{{ $rm->mobile }}</td>
                        <td class="py-2">{{ $rm->email }}</td>
                        <td class="py-2">{{ $rm->children_count }}</td>
                        <td class="py-2 text-right">
                            <a href="{{ route('manager.rms.edit', $rm) }}" class="text-blue-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
