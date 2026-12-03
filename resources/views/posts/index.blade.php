@extends('layouts.app')

@section('next_to_button')
<div class = "flex pl-3">
                <a href="{{route('posts.create')}}" class="btn btn-dark px-6 py-3 mb-4">Create a Post</a>
</div>
@endsection
@section('content')
<h1><livewire:notification-output/></h1>
<section>
    
    <div class = "mb-3"> <livewire:search-posts /></div>


    <div class="mt-3" style="max-width: 550px;">
    {{ $posts->links() }}
</div>
</section>
@endsection