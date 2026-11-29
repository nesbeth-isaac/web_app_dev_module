@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('posts.store') }}">
    @csrf

    <p>Post Title: <input type="text" name = "title"></p>
    <p>Content:  <input type="text" name = "content"></p>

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