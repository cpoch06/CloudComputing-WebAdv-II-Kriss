<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
class CommentController extends Controller
{


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,$id)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);
        $comment = $request->all();
        $comment['user_id'] = auth()->id();
        $comment['post_id'] = $id;
        Comment::create($comment);
        return redirect()->route('comment.edit', $id);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $posts = Post::where('id', $id)->with(['comments','user'])->get();
        return view('frontend.comment.index', compact('posts'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();
        return redirect()->back();
    }
}
