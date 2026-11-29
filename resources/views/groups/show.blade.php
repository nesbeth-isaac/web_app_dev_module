@extends('layouts.app')

@section('header', 'Group Name: ' . $group->group_name)@section('backurl', route('groups.index'))
@section('content')

@if(!$group -> users -> contains(auth()->id()))
<form action="{{ route('groups.join', $id) }}" method="POST">
    <button type="submit" class="btn btn-primary mb-4">
        Join Group
    </button>
</form>
@endif
<div class = "flex flex-col">
@if($group -> users -> contains(auth()->id()))
<h1 class = "text-center text-lg text-gray-800 bg-blue-100 p-4 rounded-lg p-4">You are in this group already </h1>
@endif
</div>

<ul>

    
    Members:
    
        <ul>
            @forelse ($group->users as $user)
                <li>{{ $user->name }}</li>
            @empty
                <li>No members in this group.</li>
            @endforelse
        </ul>
</ul>




@endsection