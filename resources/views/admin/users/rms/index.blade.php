@extends('layouts.admin')

@section('title', 'Relationship Managers')

@section('content')
<div class="container-fluid px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-text-heading">Relationship Managers</h1>
            <p class="text-text-muted mt-1">Mapped to Managers. Each RM supervises a group of Affiliates.</p>
        </div>
        <a href="{{ route('admin.rms.create') }}" class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-4 py-2 rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
            + Add RM
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow border border-gray-100 p-4 mb-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                   class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-gold">
            <select name="manager_id" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">All Managers</option>
                @foreach($managers as $mg)
                    <option value="{{ $mg->id }}" {{ request('manager_id') == $mg->id ? 'selected' : '' }}>{{ $mg->name }}</option>
                @endforeach
            </select>
            <button class="bg-brand-gold text-white px-5 py-2 rounded-lg font-semibold">Filter</button>
            @if(request()->hasAny(['search', 'manager_id']))
                <a href="{{ route('admin.rms.index') }}" class="px-4 py-2 border rounded-lg">Clear</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Mobile</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Manager</th>
                    <th class="px-4 py-3 text-center">Affiliates</th>
                    <th class="px-4 py-3">Earnings (3%)</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rms as $rm)
                    @php
                        $rows    = $earnings[$rm->id] ?? collect();
                        $pending = (float) ($rows->firstWhere('status','pending')->total ?? 0);
                        $approved= (float) ($rows->firstWhere('status','approved')->total ?? 0);
                        $paid    = (float) ($rows->firstWhere('status','paid')->total ?? 0);
                        $lifetime= $pending + $approved + $paid;
                    @endphp
                    <tr class="border-t">
                        <td class="px-4 py-3">#{{ $rm->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $rm->name }}</td>
                        <td class="px-4 py-3">{{ $rm->mobile }}</td>
                        <td class="px-4 py-3">{{ $rm->email }}</td>
                        <td class="px-4 py-3">{{ $rm->parent?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">{{ $rm->children_count }}</td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-text-heading">&#8377;{{ number_format($lifetime, 2) }}</div>
                            <div class="text-[10px] text-text-muted">
                                <span style="color:#b45309;">P &#8377;{{ number_format($pending,2) }}</span> ·
                                <span style="color:#15803d;">Pd &#8377;{{ number_format($paid,2) }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.rms.show', $rm) }}" class="text-blue-600 hover:underline">View</a>
                            <a href="{{ route('admin.rms.edit', $rm) }}" class="text-blue-600 hover:underline ml-2">Edit</a>
                            <form action="{{ route('admin.rms.destroy', $rm) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this RM?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline ml-2">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-text-muted">No Relationship Managers yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $rms->links() }}</div>
</div>
@endsection
