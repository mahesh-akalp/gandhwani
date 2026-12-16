@extends('layouts.app')
@section('title', 'Admin – Gandhwani Contest')
@section('body')
<div class="admin-bar">
    <div class="wrap">
        <a href="{{ route('admin.contacts.index') }}" class="brand">Gandhwani <span>Admin</span></a>
        <a href="{{ route('home') }}" target="_blank" style="color:#cfdcec">View site</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf
            <button class="btn btn-ghost sm" style="margin:0;color:#fff">Logout</button>
        </form>
    </div>
</div>
<div class="admin-main"><div class="wrap">@yield('content')</div></div>
@endsection
