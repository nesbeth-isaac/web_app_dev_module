@extends('layouts.app')

@section('next_to_button')
<div class = "flex pl-3">
                <a href="{{route('posts.create')}}" class="btn btn-dark px-6 py-3 mb-4">Create a Post</a>
</div>
@endsection
@section('content')
  
@foreach ($posts as $post)
        <div class="grid grid-cols-3 gap-4 items-center">
    <a class="inline-text py-3 px-3 max-w-md rounded mb-3 
        hover:bg-gray-200 hover:underline" href="{{ route('posts.show', ['id' => $post->id]) }}">{{ $post->title }}</a>
    <span class="text-center py-3 px-3 max-w-md rounded mb-3 
        hover:bg-gray-200 hover:underline"><a  href="{{ route('groups.show', ['id' => $post->group_id]) }}">{{ $post->group->group_name }}</a></span>
    <span class = "text-right"><a  href="{{ route('users.show', ['id' => $post->user_id]) }}">{{ $post->user->name }}</a></span>

</div>
    @endforeach

    
    <div class = "mb-3"></div>


    <div class="mt-3" style="max-width: 550px;">
    {{ $posts->links() }}
    </div>
@endsection