@extends('layouts.app')
@section('title', 'Admin Login')
@section('body')
<div class="login-box">
    <h3>Admin Login</h3>
    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <label style="font-weight:400"><input type="checkbox" name="remember" value="1"> Remember me</label>
        @error('email')<p class="err">{{ $message }}</p>@enderror
        <button class="btn btn-primary block">Login</button>
    </form>
</div>
@endsection
