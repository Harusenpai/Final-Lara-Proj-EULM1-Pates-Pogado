@extends('layouts.auth-org')
@section('title','Sign in')
@section('content')
<h1>Welcome back</h1><p>Sign in to your organization workspace.</p>
@if(session('status'))<div class="flash success">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('login') }}">@csrf
<div class="auth-field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com">@include('partials.field-error',['field'=>'email'])</div>
<div class="auth-field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter password">@include('partials.field-error',['field'=>'password'])</div>
<div class="auth-row"><label class="remember"><input name="remember" type="checkbox"> Remember me</label><a class="auth-link" href="{{ route('password.request') }}">Forgot password?</a></div>
<button class="btn primary" type="submit">Sign in</button></form><p class="auth-meta">New staff member? <a class="auth-link" href="{{ route('register') }}">Create account</a></p>
@endsection
