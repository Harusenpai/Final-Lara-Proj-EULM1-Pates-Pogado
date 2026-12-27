@extends('layouts.auth-org')
@section('title','Register')
@section('content')
<h1>Create account</h1><p>New registrations receive the Staff role.</p>
<form method="POST" action="{{ route('register') }}">@csrf
<div class="auth-field"><label for="name">Full name</label><input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">@include('partials.field-error',['field'=>'name'])</div>
<div class="auth-field"><label for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">@include('partials.field-error',['field'=>'email'])</div>
<div class="auth-field"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="new-password">@include('partials.field-error',['field'=>'password'])</div>
<div class="auth-field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
<button class="btn primary" type="submit">Create staff account</button></form><p class="auth-meta">Already registered? <a class="auth-link" href="{{ route('login') }}">Sign in</a></p>
@endsection
