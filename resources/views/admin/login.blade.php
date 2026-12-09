@extends('admin.layout')
@section('title', 'Log in')
@section('content')
<div class="card" style="max-width:420px;margin:40px auto">
    <h1>Admin log in</h1>
    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf
        <div style="margin-bottom:14px">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div style="margin-bottom:14px">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            @error('password')<p class="err">{{ $message }}</p>@enderror
        </div>
        <label style="display:flex;gap:8px;align-items:center;font-weight:400"><input type="checkbox" name="remember" value="1" style="width:auto"> Keep me logged in</label>
        <p style="margin:18px 0 0"><button class="btn" type="submit">Log in</button></p>
    </form>
</div>
@endsection
