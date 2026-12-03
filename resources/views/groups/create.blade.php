@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('groups.store') }}">
    @csrf

    <p>Group Name: <input type="text" name = "group_name"></p>
        


    <input type = "submit" value = "Submit">
    <a href = "{{route('dashboard')}}">Cancel</a>
</form>

@endsection