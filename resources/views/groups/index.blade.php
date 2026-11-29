@extends('layouts.app')


@section('header', 'All groups')
@section('content')

    
    @foreach ($groups as $group)
        <a class="inline-text max-w-md rounded mb-2 hover:bg-gray-200 block py-3 hover:underline" href ="{{route('groups.show', ['id' => $group -> id]) }}"> {{ $group->group_name }}></a>
    @endforeach

    <div class="mt-3" style="max-width: 550px;">
    {{ $groups->links() }}
    </div>

@endsection

