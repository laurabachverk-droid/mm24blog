@extends('partials.layout')
@section('content')
<div class="mx-auto max-w-5xl p-6 space-y-5">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold">Tags</h1>
        <a href="{{ route('tags.create') }}" class="btn btn-primary">Add tag</a>
    </div>
    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    <div class="overflow-x-auto">
        <table class="table table-zebra">
            <thead><tr><th>Name</th><th>Posts</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($tags as $tag)
                <tr>
                    <td>{{ $tag->name }}</td><td>{{ $tag->posts_count }}</td>
                    <td class="flex gap-2">
                        <a class="btn btn-sm btn-warning" href="{{ route('tags.edit', $tag) }}">Edit</a>
                        <form method="POST" action="{{ route('tags.destroy', $tag) }}" onsubmit="return confirm('Delete this tag?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-error" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty <tr><td colspan="3">No tags yet.</td></tr> @endforelse
            </tbody>
        </table>
    </div>
    {{ $tags->links('partials.simple-pagination') }}
</div>
@endsection
