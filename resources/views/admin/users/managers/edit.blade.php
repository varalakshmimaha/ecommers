@extends('layouts.admin')

@section('title', 'Edit Manager')

@section('content')
<div class="container-fluid px-4 py-6">
    <h1 class="text-2xl font-bold text-text-heading mb-6">Edit Manager — {{ $manager->name }}</h1>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.managers.update', $manager) }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-2xl">
        @csrf @method('PUT')
        @include('admin.users.managers._form', ['manager' => $manager])
        <div class="flex gap-3 mt-6">
            <button class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white px-6 py-2 rounded-lg font-semibold">Save</button>
            <a href="{{ route('admin.managers.index') }}" class="px-6 py-2 border rounded-lg">Cancel</a>
        </div>
    </form>
</div>
@endsection
