@extends('partials.layout')
@section('content')
<div class="mx-auto max-w-3xl p-6 space-y-6">
    <h1 class="text-3xl font-bold">Profile settings</h1>
    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    <section class="card bg-base-200 shadow"><div class="card-body">
        <h2 class="card-title">Profile information</h2>
        <p class="text-sm opacity-70">Update your account name and email address.</p>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">@csrf @method('PATCH')
            <label class="form-control"><span class="label-text mb-1">Name</span><input class="input input-bordered" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name"></label>
            @error('name') <p class="text-error text-sm">{{ $message }}</p> @enderror
            <label class="form-control"><span class="label-text mb-1">Email</span><input class="input input-bordered" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username"></label>
            @error('email') <p class="text-error text-sm">{{ $message }}</p> @enderror
            @if ($user instanceof IlluminateContractsAuthMustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="text-warning text-sm">Your email address is unverified.
                    <button form="send-verification" class="link">Resend verification email</button>
                </p>
            @endif
            <button class="btn btn-primary">Save profile</button>
        </form>
        <form id="send-verification" method="POST" action="{{ route('verification.send') }}">@csrf</form>
    </div></section>
    <section class="card bg-base-200 shadow"><div class="card-body">
        <h2 class="card-title">Update password</h2>
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">@csrf @method('PUT')
            <label class="form-control"><span class="label-text mb-1">Current password</span><input class="input input-bordered" type="password" name="current_password" required autocomplete="current-password"></label>
            @error('current_password', 'updatePassword') <p class="text-error text-sm">{{ $message }}</p> @enderror
            <label class="form-control"><span class="label-text mb-1">New password</span><input class="input input-bordered" type="password" name="password" required autocomplete="new-password"></label>
            @error('password', 'updatePassword') <p class="text-error text-sm">{{ $message }}</p> @enderror
            <label class="form-control"><span class="label-text mb-1">Confirm new password</span><input class="input input-bordered" type="password" name="password_confirmation" required autocomplete="new-password"></label>
            <button class="btn btn-primary">Update password</button>
        </form>
    </div></section>
    <section class="card bg-base-200 border border-error/40 shadow"><div class="card-body">
        <h2 class="card-title text-error">Delete account</h2>
        <p class="text-sm opacity-70">Deleting your account permanently removes your account and its data.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to permanently delete your account?')" class="space-y-3">@csrf @method('DELETE')
            <label class="form-control"><span class="label-text mb-1">Confirm your password</span><input class="input input-bordered" type="password" name="password" required autocomplete="current-password"></label>
            @error('password', 'userDeletion') <p class="text-error text-sm">{{ $message }}</p> @enderror
            <button class="btn btn-error">Delete account</button>
        </form>
    </div></section>
</div>
@endsection
