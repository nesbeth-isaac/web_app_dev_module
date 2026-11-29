@extends('layouts.app')

@section('title', 'All Users')

@section('content')
    <p>HelloHelloHelloHelloHello</p>
    @foreach ($users as $user)
        <p>{{ $user->name }}</p>
    @endforeach

    {{ $users->links() }}
@endsection

