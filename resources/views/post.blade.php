@extends('partials.layout')
@section('content')
    <div class="container mx-auto max-w-4xl p-4">
        @include('partials.post-card')
        <h1 class="text-2xl font-bold mt-8 mb-4">Comments</h1>
        @auth
            <form method="POST" action="{{ route('comments.store', $post) }}" class="card bg-base-200 p-4 gap-3 mb-6">
                @csrf
                <label for="body" class="font-semibold">Add a comment</label>
                <textarea id="body" name="body" class="textarea textarea-bordered w-full" rows="4" maxlength="5000" required>{{ old('body') }}</textarea>
                @error('body') <p class="text-error text-sm">{{ $message }}</p> @enderror
                <div><button type="submit" class="btn btn-primary">Post comment</button></div>
            </form>
        @else
            <p class="mb-6">Please <a class="link link-primary" href="{{ route('login') }}">log in</a> to leave a comment.</p>
        @endauth
        @if (session('status')) <div class="alert alert-success mb-4">{{ session('status') }}</div> @endif
        @forelse($post->comments()->with('user')->latest()->get() as $comment)
            <div class="card bg-base-300 shadow-sm mt-2">
                <div class="card-body">
                    <p>{{ $comment->body }}</p>
                    <span class="text-base-content/70">{{ $comment->user->name }}</span>
                    <span class="text-base-content/70">{{ $comment->created_at->diffForHumans() }}</span>
                </div>
            </div>
        @empty
            <p class="text-base-content/70">No comments yet. Be the first to comment.</p>
        @endforelse
    </div>
@endsection
