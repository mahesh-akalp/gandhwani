<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('heading', 'Admin') – Gandhwani Contest</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="adm">
@php
    $t = request('type');
    $onEntries = request()->routeIs('admin.contacts.*');
    $n = fn ($type = null) => $type ? \App\Models\Contact::where('type', $type)->count() : \App\Models\Contact::count();
@endphp
<aside class="side" id="side">
    <a class="s-brand" href="{{ route('admin.dashboard') }}">Gandhwani <span>Admin</span></a>
    <nav class="s-nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">📊 Dashboard</a>
        <a href="{{ route('admin.contacts.index') }}" class="{{ $onEntries && ! $t ? 'on' : '' }}">📋 All entries <em>{{ $n() }}</em></a>
        <a href="{{ route('admin.contacts.index', ['type' => 'apply']) }}" class="{{ $onEntries && $t === 'apply' ? 'on' : '' }}">🎬 Applications <em>{{ $n('apply') }}</em></a>
        <a href="{{ route('admin.contacts.index', ['type' => 'contact']) }}" class="{{ $onEntries && $t === 'contact' ? 'on' : '' }}">✉️ Contact messages <em>{{ $n('contact') }}</em></a>
    </nav>
    <div class="s-foot nav s-nav">
        <a href="{{ route('home') }}" target="_blank">🌐 View website</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">🚪 Logout</button></form>
    </div>
</aside>

<div class="main">
    <header class="top">
        <button class="menu" id="menu" aria-label="Menu">☰</button>
        <h1>@yield('heading')</h1>
        <div class="me"><span>{{ auth()->user()->name }}</span><div class="av">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div></div>
    </header>
    <div class="content">
        @if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
        @yield('content')
    </div>
</div>
<script>
    document.getElementById('menu').addEventListener('click', () => document.getElementById('side').classList.toggle('open'));
    document.addEventListener('click', e => { if (!e.target.closest('#side,#menu')) document.getElementById('side').classList.remove('open'); });
</script>
@stack('scripts')
</body>
</html>
