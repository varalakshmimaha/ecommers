@extends('layouts.admin')

@section('title', 'Commission Settings')

@section('content')
<div class="container-fluid px-4 py-6 max-w-3xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-text-heading">Commission Settings</h1>
        <p class="text-text-muted mt-1">Percentages applied to every referred order's <strong>subtotal</strong>. Commissions are created as <em>pending</em> on order placement and must be manually approved.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 mb-4">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.commission-settings.update') }}" method="POST" class="bg-white rounded-xl shadow p-6">
        @csrf @method('PUT')

        @php
            $byRole = $settings->keyBy('role');
            $labels = [
                'affiliate' => ['Affiliate', 'Direct referrer earns on the order subtotal.'],
                'rm'        => ['Relationship Manager', 'Override on affiliates they supervise.'],
                'manager'   => ['Manager', 'Override on the full team below them.'],
            ];
        @endphp

        <div class="space-y-5">
            @foreach($labels as $role => $meta)
                @php $row = $byRole->get($role); @endphp
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center border-b pb-4 last:border-b-0">
                    <div>
                        <div class="font-semibold text-text-heading">{{ $meta[0] }}</div>
                        <div class="text-xs text-text-muted">{{ $meta[1] }}</div>
                    </div>
                    <div>
                        <label class="block text-xs text-text-muted mb-1">Percentage (%)</label>
                        <input type="number" name="rates[{{ $role }}]" step="0.01" min="0" max="100" required
                               value="{{ old('rates.'.$role, $row?->percentage ?? 0) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label class="inline-flex items-center space-x-2">
                            <input type="checkbox" name="active[{{ $role }}]" value="1"
                                   {{ ($row?->is_active ?? true) ? 'checked' : '' }}
                                   class="accent-brand-gold">
                            <span class="text-sm">Active</span>
                        </label>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            <button class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-6 py-2 rounded-lg font-semibold">
                Save Rates
            </button>
        </div>
    </form>
</div>
@endsection
