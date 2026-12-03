@extends('layouts.app')

@section('next_to_button')
@if($group->groupUsers->where('user_id', auth()->id())->where('group_access_level_id', 2)->isNotEmpty())
<div class = "flex pl-3">
                <form action="{{route('groups.remove_user', ['id' => $group -> id, 'uId' => auth() -> id()])}}" method = "POST">
                @csrf
                @method("DELETE")
                <button type = 'submit' class="btn btn-dark px-6 py-3 mb-4">Leave Group </button>
</form>

</div>
@endif

@endsection

@section('header', 'Group Name: ' . $group->group_name)@section('backurl', route('groups.index'))


@section('content')



@if(!$group -> users -> contains(auth()->id()))
<form action="{{ route('groups.join', $id) }}" method="POST">
    <button type="submit" class="btn btn-primary mb-4">
        Join Group
    </button>
</form>
@endif

{{-- Note to self: Gets where the user and group name match, and then checks whether group_access_level_id is 1 
    and returns true --}}
<div class = "flex flex-col">
    
@if($group->groupUsers->where('user_id', auth()->id())->where('group_access_level_id', 1)->isNotEmpty())
<h1 class = "text-center text-lg text-gray-800 bg-blue-100 p-4 rounded-lg p-4">You adminstrate this group </h1>

@elseif($group->groupUsers->where('user_id', auth()->id())->where('group_access_level_id', 2)->isNotEmpty())

<h1 class = "text-center text-lg text-gray-800 bg-blue-100 p-4 rounded-lg p-4">You are part of this group </h1>

@endif
</div>

<ul>

    
    Members:
    
        <ul>
            @forelse ($group->users as $user)
                 @if($group->groupUsers->where('user_id', auth()->id())->where('group_access_level_id', 1)->isNotEmpty())
                <li>
    {{ $user->name }}
    <form action="{{ route('groups.remove_user', ['id' => $group->id, 'uId' => $user->id]) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-red-600 hover:underline">Remove User</button>
    </form>
</li>
                @else
                <li>{{$user -> name}}</li>
                @endif
            @empty
                <li>No members in this group.</li>
               
            @endforelse
        </ul>
</ul>




@endsection