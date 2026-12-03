@extends('layouts.app')



@section('header', 'Post Title: ' . $post->title)@section('backurl', route('posts.index'))

@section('content')
<div class = "flex flex-col">
@if($post->user_id === auth()->id())
    <h1 class="text-center text-lg text-gray-800 bg-blue-100 p-4 rounded-lg">You created this post</h1>
@endif
</div>

@if($post->user_id === auth()->id())
<div class = "flex pt-2">

    <form method = "POST" action = "{{route('posts.destroy', ['id' => $post -> id])}}">

        @csrf
        @method('DELETE')

    <button class = "btn btn-danger px-6 py-3 mb-4" type = "submit">Delete</button>
    </form>

    <div class = "pl-3">
    <a class = "btn btn-dark px-6 py-3 mb-4" href="{{route('posts.edit', ['id' => $post -> id])}}">Edit Post</a>
</div>
 
</div>
@endif


<a class = "text-xl underline mb-3" href="{{ route('users.show', ['id' => $post->user_id]) }}">By {{$post -> user -> name}}</a>

<p class = "text-l">Date: {{$post->created_at}}</p>
<p class = "text-1">Last Updated: {{$post -> updated_at}}</p>




<livewire:like :post="$post" />


<p>{{$post->content}}</p>

<section>
        <h2>Comments</h2>
        <livewire:comments :post="$post" :comments="$comments" />    
</section>




@endsection