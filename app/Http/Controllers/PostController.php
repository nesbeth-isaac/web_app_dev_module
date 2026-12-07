<?php

namespace App\Http\Controllers;
use App\Models\Post; 
use App\Models\Group; 
use App\Weather;

use Illuminate\Http\Request;


#Researched extra feature - using rules
use Illuminate\Validation\Rule; 

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $groupIds = $user->groups()->pluck('groups.id');

        $posts = Post::with(['user', 'group'])
        ->whereIn('group_id', $groupIds)
        ->latest()
        ->paginate(10);

        return view('posts.index', ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $groups = auth()->user()->groups;
        return view('posts.create', ['groups' => $groups]); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
        'title' => 'required|max:50', 
        'content' => 'required|max: 1000', 
        'group_id' => 'required|numeric', 
        'image' => 'nullable|image|max:2048', 
        Rule::in(auth()->user()->groups()->pluck('groups.id'))
        ]);

        $p = new Post;
    $p -> user_id = auth() -> id(); 
    $p -> group_id = 
    $p->title = $validatedData['title'];
    $p->content = $validatedData['content'];
    $p->group_id = $validatedData['group_id'];

    if ($request->hasFile('image')) {
        $p -> image = $request->file('image')->store('image_posts', 'public');
    }

    $p->save();

    session()->flash('message', 'Post was created.');

    return redirect() -> route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::findOrFail($id); 

        $likes = $post -> likes; 

        $comments = $post -> comments; 
        
        return view('posts.show', ['post' => $post, 'id' => $id, 'likes' => $likes, 'comments' => $comments]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::findOrFail($id); 

        $groups = auth()->user()->groups;
        

        return view('posts.edit', ['post' => $post, 'groups' => $groups]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $p = Post::findOrFail($id); 
        $validatedData = $request->validate([
        'title' => 'required|max:50', 
        'content' => 'required|max: 1000', 
        'group_id' => 'required|numeric', 
        Rule::in(auth()->user()->groups()->pluck('groups.id'))
        ]);

    $p -> user_id = auth() -> id(); 
    $p -> group_id = 
    $p->title = $validatedData['title'];
    $p->content = $validatedData['content'];
    $p->group_id = $validatedData['group_id'];

    $p->save();

    return redirect()->route('posts.show', ['id' => $p->id]); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id); 

        $post -> delete(); 

        return redirect() -> route('posts.index');
    }

    public function weather(Weather $foo) {
        $data = $foo->getCurrentWeather();

        dd($data);

    }
}
