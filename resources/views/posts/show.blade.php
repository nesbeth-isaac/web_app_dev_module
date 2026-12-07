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

<div class="border-3 border-gray-300 p-2">
<a class = "text-xl underline mb-3" href="{{ route('users.show', ['id' => $post->user_id]) }}">By {{$post -> user -> name}}</a>

<p class = "text-l">Date: {{$post->created_at}}</p>
<p class = "text-1">Last Updated: {{$post -> updated_at}}</p>




<livewire:like :post="$post" />

<div class = "pb-3"></div>

@if ($post->image)

    <img class="max-w-md max-h-80" src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}">
@endif

<div class = "pt-3 pb-3">
<p>
    {{ $post->content }}
</p>
</div>
<section>
        <h2 class="text-2xl font-bold my-4">Comments</h2>
        <livewire:comments :post="$post" :comments="$comments" />    
</section>


</div>

@endsection