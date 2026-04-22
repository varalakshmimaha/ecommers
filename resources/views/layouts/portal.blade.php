<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal') - Suwish</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">

@php
    $user = auth()->user();
    $roleLabel = [
        \App\Models\User::ROLE_MANAGER   => 'Manager Portal',
        \App\Models\User::ROLE_RM        => 'RM Portal',
        \App\Models\User::ROLE_AFFILIATE => 'Affiliate Portal',
    ][$user->role] ?? 'Portal';
    $portalHome = [
        \App\Models\User::ROLE_MANAGER   => route('manager.dashboard'),
        \App\Models\User::ROLE_RM        => route('rm.dashboard'),
        \App\Models\User::ROLE_AFFILIATE => route('affiliate.dashboard'),
    ][$user->role] ?? '/';
@endphp

<header class="bg-gradient-to-r from-brand-gold via-brand-amber to-brand-crimson text-white shadow">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="{{ $portalHome }}" class="text-xl font-bold">{{ $roleLabel }}</a>
        <nav class="flex items-center gap-5 text-sm">
            @if($user->role === 'manager')
                <a href="{{ route('manager.dashboard') }}" class="hover:underline">Dashboard</a>
                <a href="{{ route('manager.rms.index') }}" class="hover:underline">My RMs</a>
                <a href="{{ route('manager.team') }}" class="hover:underline">Team</a>
                <a href="{{ route('manager.earnings') }}" class="hover:underline">Earnings</a>
            @elseif($user->role === 'rm')
                <a href="{{ route('rm.dashboard') }}" class="hover:underline">Dashboard</a>
                <a href="{{ route('rm.affiliates.index') }}" class="hover:underline">My Affiliates</a>
                <a href="{{ route('rm.earnings') }}" class="hover:underline">Earnings</a>
            @elseif($user->role === 'affiliate')
                <a href="{{ route('affiliate.dashboard') }}" class="hover:underline">Dashboard</a>
                <a href="{{ route('affiliate.customers.index') }}" class="hover:underline">End Customers</a>
                <a href="{{ route('affiliate.referrals') }}" class="hover:underline">Referrals</a>
                <a href="{{ route('affiliate.earnings') }}" class="hover:underline">Earnings</a>
            @endif
            <a href="{{ route('home') }}" class="border-l border-white/40 pl-5 hover:underline">← Back to Site</a>
            <span>{{ $user->name }}</span>
            <form action="{{ route('user.logout') }}" method="POST" class="inline">
                @csrf
                <button class="text-sm hover:underline">Logout</button>
            </form>
        </nav>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 py-6">
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
