@extends('partials.layout')
@section('content')
<div class="mx-auto max-w-6xl p-6 space-y-6"><div><h1 class="text-3xl font-bold">Dashboard</h1><p class="opacity-70 mt-1">Welcome back, {{ auth()->user()->name }}.</p></div>
<div class="grid gap-4 md:grid-cols-2">
<div class="card bg-base-200 shadow"><div class="card-body"><h2 class="card-title">Your posts</h2><p>Manage the posts you have published.</p><div class="card-actions"><a class="btn btn-primary" href="{{ route('posts.index') }}">Manage posts</a></div></div></div>
<div class="card bg-base-200 shadow"><div class="card-body"><h2 class="card-title">Your profile</h2><p>Update your account information and password.</p><div class="card-actions"><a class="btn btn-primary" href="{{ route('profile.edit') }}">Edit profile</a></div></div></div>
<div class="card bg-base-200 shadow"><div class="card-body"><h2 class="card-title">Tags</h2><p>Manage tags used to organize posts.</p><div class="card-actions"><a class="btn btn-primary" href="{{ route('tags.index') }}">Manage tags</a></div></div></div>
</div></div>
@endsection
