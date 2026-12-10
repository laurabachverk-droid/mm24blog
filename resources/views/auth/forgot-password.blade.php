@extends('partials.layout')
@section('content')
<div class="mx-auto max-w-lg p-6"><div class="card bg-base-200 shadow-xl"><div class="card-body">
<h1 class="card-title text-2xl">Forgot password?</h1><p class="text-sm opacity-80">{{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}</p>
@if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
<form method="POST" action="{{ route('password.email') }}" class="space-y-4">@csrf
<label class="form-control"><span class="label-text mb-1">Email</span><input id="email" name="email" type="email" value="{{ old('email') }}" class="input input-bordered" required autofocus autocomplete="username"></label>
@error('email') <p class="text-error text-sm">{{ $message }}</p> @enderror
<button class="btn btn-primary w-full">Email Password Reset Link</button></form>
</div></div></div>
@endsection
