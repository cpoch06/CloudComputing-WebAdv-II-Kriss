<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use RealRashid\SweetAlert\Facades\Alert;
class PostController extends Controller
{
    public function chat()
    {
        return view('frontend.chat.firstchat');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('user')->orderBy('created_at', 'desc')->get();
        return view('frontend.chat.chat', compact('posts'));
    }
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('frontend.chat.edit', compact('post'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $posts = $request->validate([
            'description' => 'required|string|max:1000',
            'image' => 'nullable|image'
        ]);
        $posts['user_id'] = auth()->id();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/posts', $filename);
            $posts['image'] = $filename;
        }
        
        Post::create($posts);
        return redirect()->route('community.chat');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $request->validate([
            'description' => 'required|string|max:1000',
            'image' => 'nullable|image'
        ]);

        $post = Post::findOrFail($id);

        $post->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/posts', $filename);
            $post->image = $filename;
        }
        $post->user_id = auth()->id();

        $post->save();

        return redirect()->route('community.chat');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('community.chat');
    }
}
