@extends('partials.layout')
@section('content')
<div class="mx-auto max-w-lg p-6"><div class="card bg-base-200 shadow-xl"><div class="card-body"><h1 class="card-title text-2xl">Verify your email</h1>
<p>{{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}</p>
@if (session('status') == 'verification-link-sent') <div class="alert alert-success">A new verification link has been sent to your email address.</div> @endif
<div class="flex flex-wrap gap-2"><form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn btn-primary">Resend Verification Email</button></form><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost">Log Out</button></form></div>
</div></div></div>
@endsection
