@php
    $edit = isset($rm) && $rm;
    $profile = $edit ? $rm->affiliateProfile : null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Manager <span class="text-red-500">*</span></label>
        <select name="parent_id" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
            <option value="">-- Select Manager --</option>
            @foreach($managers as $mg)
                <option value="{{ $mg->id }}"
                    {{ old('parent_id', $edit ? $rm->parent_id : '') == $mg->id ? 'selected' : '' }}>
                    {{ $mg->name }} ({{ $mg->mobile }})
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $edit ? $rm->name : '') }}" required
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Mobile <span class="text-red-500">*</span></label>
        <input type="tel" name="mobile" maxlength="10" pattern="[0-9]{10}" required
               value="{{ old('mobile', $edit ? $rm->mobile : '') }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" value="{{ old('email', $edit ? $rm->email : '') }}" required
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
    <div></div>
    <div>
        <label class="block text-sm font-medium mb-1">Password {!! $edit ? '<span class="text-text-muted text-xs">(leave blank to keep)</span>' : '<span class="text-red-500">*</span>' !!}</label>
        <input type="password" name="password" {{ $edit ? '' : 'required' }} minlength="6"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Confirm Password {!! $edit ? '' : '<span class="text-red-500">*</span>' !!}</label>
        <input type="password" name="password_confirmation" {{ $edit ? '' : 'required' }} minlength="6"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
</div>

<h3 class="font-semibold text-text-heading mt-6 mb-3 pb-2 border-b">Bank / Payout Details</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Bank Name</label>
        <input type="text" name="bank_name" value="{{ old('bank_name', $profile?->bank_name) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Account Holder</label>
        <input type="text" name="account_holder" value="{{ old('account_holder', $profile?->account_holder) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Account Number</label>
        <input type="text" name="account_number" value="{{ old('account_number', $profile?->account_number) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">IFSC</label>
        <input type="text" name="ifsc" value="{{ old('ifsc', $profile?->ifsc) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">UPI ID</label>
        <input type="text" name="upi_id" value="{{ old('upi_id', $profile?->upi_id) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">PAN</label>
        <input type="text" name="pan_number" value="{{ old('pan_number', $profile?->pan_number) }}"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-brand-gold uppercase">
    </div>
</div>
