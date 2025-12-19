<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    // get all
    public function index()
    {
        $posts = Post::all();
        return view('dashboard', compact('posts'));
    }

    //create new
    public function create()
    {

        return view('posts.create');
    }

    //store new
    public function store(Request $request)
    {

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);
        $data['user_id'] = auth()->id();
        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'Post created successfully');
    }

    //show one post
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id == auth()->id()) {
            $data = $request->validate([
                'title' => 'required|string|max:255',
                'content' => 'required',
            ]);


            $post->update($data);

            return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
        } else {
            return redirect()->route('posts.index');
        }
    }

    //temporary delete
    public function destroy(Post $post)
    {
        if ($post->user_id != auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }

    //trash
    public function trashed()
    {
        $posts = Post::onlyTrashed()->where('user_id', auth()->id())->get();
        return view('posts.trashed', compact('posts'));
    }

    //restore deleted
    public function restore( $id)
    {
        $post = Post::onlyTrashed()
        ->where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

        $post->restore();
        return redirect()->route('posts.index')->with('success','post restored successfully');
    }
    //force deleted
    public function forcedelete($id)
    {
        $post = Post::onlyTrashed()
        ->where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

        $post->forcedelete();
        return redirect()->route('posts.index')->with('success','post deleted successfully');
    }
}
