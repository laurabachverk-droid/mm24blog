@extends('partials.layout')
@section('content')
<div class="mx-auto max-w-lg p-6"><div class="card bg-base-200 shadow-xl"><div class="card-body"><h1 class="card-title text-2xl">Confirm password</h1>
<p class="text-sm opacity-80">{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}</p>
<form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">@csrf
<label class="form-control"><span class="label-text mb-1">Password</span><input name="password" type="password" class="input input-bordered" required autocomplete="current-password" autofocus></label>@error('password') <p class="text-error text-sm">{{ $message }}</p> @enderror
<button class="btn btn-primary w-full">Confirm</button></form></div></div></div>
@endsection
