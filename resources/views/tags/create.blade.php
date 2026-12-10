@extends('partials.layout')
@section('content')
<div class="mx-auto max-w-xl p-6">
    <h1 class="text-3xl font-bold mb-6">Create tag</h1>
    <form method="POST" action="{{ route('tags.store') }}" class="space-y-4">
        @csrf
        <label class="form-control"><span class="label-text mb-2">Tag name</span><input class="input input-bordered w-full" name="name" value="{{ old('name') }}" required maxlength="100"></label>
        @error('name') <p class="text-error text-sm">{{ $message }}</p> @enderror
        <div class="flex gap-2"><button class="btn btn-primary">Save tag</button><a href="{{ route('tags.index') }}" class="btn btn-ghost">Cancel</a></div>
    </form>
</div>
@endsection
