@extends('layouts.portal')

@section('title', 'Add RM')

@section('content')
<h1 class="text-2xl font-bold text-text-heading mb-6">Add Relationship Manager</h1>

<form action="{{ route('manager.rms.store') }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-3xl">
    @csrf
    @include('portal.manager._rm-form', ['rm' => null])
    <div class="flex gap-3 mt-6">
        <button class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-6 py-2 rounded-lg font-semibold">Create RM</button>
        <a href="{{ route('manager.rms.index') }}" class="px-6 py-2 border rounded-lg">Cancel</a>
    </div>
</form>
@endsection
