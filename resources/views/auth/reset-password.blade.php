@extends('partials.layout')
@section('content')
<div class="mx-auto max-w-lg p-6"><div class="card bg-base-200 shadow-xl"><div class="card-body"><h1 class="card-title text-2xl">Reset password</h1>
<form method="POST" action="{{ route('password.store') }}" class="space-y-4">@csrf
<input type="hidden" name="token" value="{{ $request->route('token') }}">
<label class="form-control"><span class="label-text mb-1">Email</span><input name="email" type="email" value="{{ old('email', $request->email) }}" class="input input-bordered" required autofocus autocomplete="username"></label>@error('email') <p class="text-error text-sm">{{ $message }}</p> @enderror
<label class="form-control"><span class="label-text mb-1">New password</span><input name="password" type="password" class="input input-bordered" required autocomplete="new-password"></label>@error('password') <p class="text-error text-sm">{{ $message }}</p> @enderror
<label class="form-control"><span class="label-text mb-1">Confirm password</span><input name="password_confirmation" type="password" class="input input-bordered" required autocomplete="new-password"></label>
<button class="btn btn-primary w-full">Reset Password</button></form></div></div></div>
@endsection
