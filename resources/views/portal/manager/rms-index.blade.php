@extends('layouts.portal')

@section('title', 'My RMs')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-text-heading">My Relationship Managers</h1>
    <a href="{{ route('manager.rms.create') }}" class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-5 py-2 rounded-lg font-semibold">+ Add RM</a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Mobile</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Bank</th>
                <th class="px-4 py-3">Affiliates</th>
                <th class="px-4 py-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rms as $rm)
                <tr class="border-t">
                    <td class="px-4 py-3 font-medium">{{ $rm->name }}</td>
                    <td class="px-4 py-3">{{ $rm->mobile }}</td>
                    <td class="px-4 py-3">{{ $rm->email }}</td>
                    <td class="px-4 py-3">{{ $rm->affiliateProfile?->bank_name ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $rm->children_count }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('manager.rms.edit', $rm) }}" class="text-blue-600 hover:underline">Edit</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-text-muted">No RMs yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $rms->links() }}</div>
@endsection
