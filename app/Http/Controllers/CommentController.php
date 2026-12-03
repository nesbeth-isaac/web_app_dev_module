<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment; 


class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateddata = $request->validate([
        'comment' => 'required|max:250']);

        $comment = new Comment; 

        $comment->content = $validateddata['comment']; 
        $comment ->post_id = $request['post_id']; 
        $comment ->user_id = $request['user_id']; 

        $comment -> save();

        return redirect() -> route('posts.show', $comment->post_id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $comment = Comment::findOrFail($id);         

        $post = $comment->post;

        return view('comments.edit', ['comment' => $comment, 'post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $comment = Comment::findOrFail($id); 

        $validatedData = $request->validate([
        'content' => 'required|max:50'
        ]);

    $comment -> user_id = auth() -> id(); 
    $comment -> post_id = $comment -> post -> id;
    $comment->content = $validatedData['content'];
    

    $comment->save();

    return redirect()->route('posts.show', ['id' => $comment->post->id]); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
