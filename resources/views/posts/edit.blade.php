@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('posts.update', ['id' => $post->id])}}">
    @csrf
    @method('PUT')

    <p>Post Title: <input type="text" name = "title" value = '{{$post -> title}} '></p>
    <p>Content:  <input type="text" name = "content" value = '{{$post -> content}}'></p>

    <select name = 'group_id'>
        @foreach ($groups as $group)

        <option value='{{$group->id}}'>
            {{$group -> group_name}}
    
        
</option>
@endforeach
</select>


    <input type = "submit" value = "Submit">
    <a href = "{{route('dashboard')}}">Cancel</a>
</form>


@endsection