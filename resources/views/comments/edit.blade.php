@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('comments.update', ['id' => $comment->id])}}">
    @csrf
    @method('PUT')

    <p>Comment <input type="text" name = "content" value = '{{$comment -> content}} '></p>

    <input type = "submit" value = "Submit">
    <a href = "{{route('posts.show', ['id' => $post -> id])}}">Cancel</a>
</form>


@endsection