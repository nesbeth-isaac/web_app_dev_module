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

    <a class = "btn btn-dark px-6 py-3 mb-4" href="{{route('posts.edit', ['id' => $post -> id])}}">Edit Post</a>

    
</div>
@endif


<a class = "text-xl underline mb-3" href="{{ route('users.show', ['id' => $post->user_id]) }}">By {{$post -> user -> name}}</a>

<p class = "text-l">Date: {{$post->created_at}}</p>
<p class = "text-1">Last Updated: {{$post -> updated_at}}</p>

<p>Total number of likes: {{$likes -> count()}} </p>


@auth
@if ($likes->contains('user_id', auth()->id()))
<p> You've already liked this post! </p>

@else
<form method="POST" action="{{ route('likes.store') }}">
    <input type = "hidden" name = "post_id" value = "{{$post -> id}}"> 

    <input type = "submit" value = "Like">
</form>

@endif
@endauth


<p>{{$post->content}}</p>

<h1> Post a Comment </p>

<form method="POST" action="{{ route('comments.store') }}">
    @csrf

    <p>Comment <input type="text" name = "comment"></p>
        <input type = "hidden" name = "post_id" value = "{{$post -> id}}"> 
            <input type = "hidden" name = "user_id" value = "{{auth() -> id()}}"> 



     <input type = "submit">
</form> 
        

<h1>Comments</p>


@foreach ($comments as $comment)

<p>{{$comment -> content}} {{$comment -> user -> name}} </p>

@endforeach




@endsection