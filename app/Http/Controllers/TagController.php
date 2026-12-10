<?php

namespace App\\Http\\Controllers;

use App\\Models\\Tag;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('posts')->orderBy('name')->paginate(20);
        return view('tags.index', compact('tags'));
    }

    public function create()
    {
        return view('tags.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:tags,name']]);
        Tag::create($data);
        return redirect()->route('tags.index')->with('status', 'Tag created.');
    }

    public function edit(Tag $tag)
    {
        return view('tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', Rule::unique('tags', 'name')->ignore($tag->id)]]);
        $tag->update($data);
        return redirect()->route('tags.index')->with('status', 'Tag updated.');
    }

    public function destroy(Tag $tag)
    {
        $tag->posts()->detach();
        $tag->delete();
        return redirect()->route('tags.index')->with('status', 'Tag deleted.');
    }
}
