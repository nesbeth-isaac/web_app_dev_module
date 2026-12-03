@extends('layouts.app')

@section('header', 'User: ' . $users->name)@section('backurl', route('users.index'))
@section('content')

@if($users?->bio?->bio)
    <h1>Bio: {{ $users->bio->bio }}</h1>
@endif
<h1 class = "text-xl underline">Groups</h1>
@foreach ($users->groups as $group)

<a class="inline-text max-w-md rounded mb-2 hover:bg-gray-200 block py-3 hover:underline" href ="{{route('groups.show', ['id' => $group -> id]) }}"> {{ $group->group_name }}></a>
@endforeach

<h1 class = "text-xl underline">Posts</h1>
@foreach ($users->posts as $post)
<a class="inline-text max-w-md rounded mb-2 hover:bg-gray-200 block py-3 hover:underline" href ="{{route('posts.show', ['id' => $post -> id]) }}"> {{ $post->title }}></a>

@endforeach
@endsection