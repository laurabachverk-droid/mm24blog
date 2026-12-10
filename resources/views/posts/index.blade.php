@extends('partials.layout')
@section('content')
    <div class="container mx-auto p-4">
        <div class="flex justify-between items-center mb-4"><h1 class="text-2xl font-bold">My posts</h1><a href="{{ route('posts.create') }}" class="btn btn-primary">New Post</a></div>
        {{ $posts->links('partials.simple-pagination') }}
        <div class="overflow-x-auto">
        <table class="table table-zebra">
            <thead><tr><th>ID</th><th>Title</th><th>Created</th><th>Updated</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr class="hover"><td>{{ $post->id }}</td><td>{{ $post->title }}</td><td>{{ $post->created_at }}</td><td>{{ $post->updated_at }}</td>
                        <td><div class="join">
                            <a href="{{ route('posts.show', $post) }}" class="join-item btn btn-info btn-sm">View</a>
                            <a href="{{ route('posts.edit', $post) }}" class="join-item btn btn-warning btn-sm">Edit</a>
                            <form id="delete-form-{{ $post->id }}" action="{{ route('posts.destroy', $post) }}" method="POST">@csrf @method('DELETE')
                                <button type="submit" class="join-item btn btn-error btn-sm" onclick="return confirm('Delete this post?')">Delete</button>
                            </form>
                        </div></td>
                    </tr>
                @empty <tr><td colspan="5">No posts yet.</td></tr> @endforelse
            </tbody>
        </table></div>
        {{ $posts->links('partials.simple-pagination') }}
    </div>
@endsection
