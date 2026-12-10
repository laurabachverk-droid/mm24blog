<?php

namespace App\\Http\\Controllers;

use App\\Http\\Requests\\StoreCommentRequest;
use App\\Models\\Comment;
use App\\Models\\Post;
use Illuminate\\Support\\Facades\\Auth;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post)
    {
        $comment = new Comment($request->validated());
        $comment->user()->associate(Auth::user());
        $comment->post()->associate($post);
        $comment->save();

        return redirect()->route('post', $post)->with('status', 'Comment added successfully.');
    }
}
