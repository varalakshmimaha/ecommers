@extends('layouts.admin')

@section('title', 'Managers')

@section('content')
<div class="container-fluid px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-text-heading">Managers</h1>
            <p class="text-text-muted mt-1">Top-level team heads. Managers supervise Relationship Managers.</p>
        </div>
        <a href="{{ route('admin.managers.create') }}" class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-4 py-2 rounded-lg font-semibold hover:shadow-lg transition-all duration-300">
            + Add Manager
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow border border-gray-100 p-4 mb-4">
        <form method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, mobile or email..."
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-gold">
            <button class="bg-brand-gold text-white px-5 py-2 rounded-lg font-semibold">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.managers.index') }}" class="px-4 py-2 border rounded-lg">Clear</a>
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
                    <th class="px-4 py-3 text-center">RMs</th>
                    <th class="px-4 py-3">Earnings (2%)</th>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($managers as $m)
                    @php
                        $rows    = $earnings[$m->id] ?? collect();
                        $pending = (float) ($rows->firstWhere('status','pending')->total ?? 0);
                        $approved= (float) ($rows->firstWhere('status','approved')->total ?? 0);
                        $paid    = (float) ($rows->firstWhere('status','paid')->total ?? 0);
                        $lifetime= $pending + $approved + $paid;
                    @endphp
                    <tr class="border-t">
                        <td class="px-4 py-3">#{{ $m->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $m->name }}</td>
                        <td class="px-4 py-3">{{ $m->mobile }}</td>
                        <td class="px-4 py-3">{{ $m->email }}</td>
                        <td class="px-4 py-3 text-center">{{ $m->children_count }}</td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-text-heading">&#8377;{{ number_format($lifetime, 2) }}</div>
                            <div class="text-[10px] text-text-muted">
                                <span style="color:#b45309;">P &#8377;{{ number_format($pending,2) }}</span> ·
                                <span style="color:#15803d;">Pd &#8377;{{ number_format($paid,2) }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-text-muted">{{ $m->created_at?->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.managers.edit', $m) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.managers.destroy', $m) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this manager?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline ml-2">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-text-muted">No managers yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $managers->links() }}</div>
</div>
@endsection
